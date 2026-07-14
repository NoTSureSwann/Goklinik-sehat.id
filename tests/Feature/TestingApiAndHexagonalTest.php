<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Core\UseCases\AnalyzeSymptomUseCase;
use App\Models\Poli;
use App\Models\WabahGeospasial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class TestingApiAndHexagonalTest extends TestCase
{
    use RefreshDatabase;

    public function test_hexagonal_architecture_symptom_analysis_fallback(): void
    {
        // Setup Poli
        Poli::create([
            'nama_poli' => 'Poli Gigi',
            'kode_poli' => 'PL-GGI',
            'deskripsi' => 'Testing',
        ]);

        // Mock adapters to return null/fail to force regex fallback
        $this->mock(\App\Core\Adapters\GroqAIEngineAdapter::class, function ($mock) {
            $mock->shouldReceive('analyze')->andReturn(null);
        });
        $this->mock(\App\Core\Adapters\FlaskAIEngineAdapter::class, function ($mock) {
            $mock->shouldReceive('analyze')->andReturn(null);
        });

        $useCase = app(AnalyzeSymptomUseCase::class);

        // Test Local Regex Fallback (simulating when both Groq & Flask fail)
        // We will pass a request containing dental symptom
        $result = $useCase->execute('saya sakit gigi dan gusi bengkak');

        $this->assertEquals('success', $result['status']);
        $this->assertEquals('Poli Gigi', $result['data']['rekomendasi_poli_nama']);
        $this->assertStringContainsString('Hindari makanan manis', $result['data']['saran_tindakan']);
    }

    public function test_health_check_endpoint(): void
    {
        $response = $this->getJson('/api/testing/health');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'status',
            'components' => [
                'database',
                'groq_api',
                'pusher_websockets',
                'flask_ai_microservice',
            ],
            'timestamp',
        ]);
    }

    public function test_webhook_registration_and_dispatch(): void
    {
        // 1. Clear previous logs
        $this->postJson('/api/testing/clear-webhook-logs');

        // 2. Register Webhook Target
        $targetUrl = 'https://mock-webhook-target.local/receiver';
        $response = $this->postJson('/api/testing/register-webhook', [
            'url' => $targetUrl,
        ]);
        $response->assertStatus(200);
        $this->assertContains($targetUrl, \App\Services\WebhookService::getRegisteredUrls());

        // 3. Create an Outbreak record (should trigger Webhook dispatch)
        WabahGeospasial::create([
            'nama_penyakit' => 'Demam Berdarah',
            'latitude' => -6.1754,
            'longitude' => 106.8272,
            'kota' => 'Jakarta Pusat',
            'radius_km' => 5.0,
            'tingkat_bahaya' => 'Tinggi',
            'kasus_aktif' => 12,
            'rekomendasi_ai' => 'Gunakan obat nyamuk.',
        ]);

        // 4. Poll Webhook Logs
        $logsResponse = $this->getJson('/api/testing/webhook-logs');
        $logsResponse->assertStatus(200);
        
        $logs = $logsResponse->json('logs');
        $this->assertNotEmpty($logs);
        $this->assertEquals('outbreak.updated', $logs[0]['event']);
        $this->assertEquals('Demam Berdarah', $logs[0]['payload']['nama_penyakit']);
        $this->assertEquals('Jakarta Pusat', $logs[0]['payload']['kota']);
    }

    public function test_queue_metrics_polling(): void
    {
        $response = $this->getJson('/api/testing/queue-metrics');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'date',
            'metrics' => [
                'total_antrean',
                'menunggu',
                'dipanggil',
                'selesai_diperiksa',
            ]
        ]);
    }
}
