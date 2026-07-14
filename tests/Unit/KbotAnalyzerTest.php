<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\KbotAnalyzerService;
use PHPUnit\Framework\TestCase;

class KbotAnalyzerTest extends TestCase
{
    protected KbotAnalyzerService $analyzer;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mocking dependencies if necessary. 
        // For unit testing the logic, we can instantiate it directly.
        $this->analyzer = new KbotAnalyzerService();
    }

    /**
     * Test 1: Menguji Fallback Rule-based (Sapaan)
     */
    public function test_rule_based_fallback_sapaan(): void
    {
        // Reflection untuk memanggil protected method buildFallbackResponse
        $reflection = new \ReflectionClass(KbotAnalyzerService::class);
        $method = $reflection->getMethod('buildFallbackResponse');
        $method->setAccessible(true);

        $response = $method->invokeArgs($this->analyzer, [
            'halo', // teks input
            ['score' => 0.0], // severity
            ['symptoms' => [], 'emotions' => [], 'duration' => ''] // extracted
        ]);

        $this->assertStringContainsString('Halo! 👋 Saya **kBot**', $response);
    }

    /**
     * Test 2: Menguji Deteksi Emosi Negatif / Panik
     */
    public function test_negative_emotion_detection(): void
    {
        $extracted = $this->analyzer->extractSymptoms('saya sangat panik dan takut');
        $this->assertNotEmpty($extracted['emotions']);
        $this->assertContains('panik', $extracted['emotions']);

        $extractedBiasa = $this->analyzer->extractSymptoms('saya demam biasa');
        $this->assertEmpty($extractedBiasa['emotions']);
    }

    /**
     * Test 3: Menguji Triase Berdasarkan Kata Kunci Ekstrem
     */
    public function test_severity_scoring_red_tag(): void
    {
        $extracted = [
            'symptoms' => ['pendarahan hebat', 'tidak sadar', 'sesak napas ekstrim'],
            'body_parts' => [],
            'emotions' => [],
            'duration' => null,
        ];
        
        $result = $this->analyzer->scoreSeverity('pendarahan hebat dan tidak sadar', $extracted);
        
        // Pendarahan hebat & sesak napas = skor tinggi
        $this->assertGreaterThan(7.0, $result['raw_score']);
        $this->assertStringContainsString('RED TAG', $result['cdc_triage']);
    }
}
