<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\KbotAnalyzerService;
use App\Models\KnowledgeBase;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Log;

class KbotAdminController extends Controller
{
    protected KbotAnalyzerService $analyzer;

    public function __construct(KbotAnalyzerService $analyzer)
    {
        $this->analyzer = $analyzer;
    }

    /**
     * Dashboard Metrik kBot
     */
    public function metrics()
    {
        $metrics = $this->analyzer->getFeedbackMetrics();
        return view('admin.kbot_metrics', compact('metrics'));
    }

    /**
     * Halaman Manajemen Knowledge Base (RAG)
     */
    public function knowledge()
    {
        $knowledgeBases = KnowledgeBase::orderBy('created_at', 'desc')->get();
        return view('admin.kbot_knowledge', compact('knowledgeBases'));
    }

    /**
     * Upload dan parse PDF untuk RAG
     */
    public function uploadPdf(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|mimes:pdf|max:10240', // max 10MB
        ]);

        try {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // Simpan file asli (opsional)
            $file->storeAs('public/knowledge_bases', $fileName);

            // Ekstrak teks dari PDF menggunakan Smalot
            $parser = new Parser();
            $pdf = $parser->parseFile($file->getPathname());
            $text = $pdf->getText();

            // Bersihkan teks
            $cleanText = preg_replace('/\s+/', ' ', $text);
            $cleanText = trim($cleanText);

            // Simpan ke database
            KnowledgeBase::create([
                'title' => $request->title,
                'file_name' => $fileName,
                'content' => $cleanText,
            ]);

            return redirect()->route('admin.kbot.knowledge')->with('success', 'PDF berhasil diunggah dan diekstrak menjadi ' . strlen($cleanText) . ' karakter.');

        } catch (\Exception $e) {
            Log::error('PDF Upload Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses PDF: ' . $e->getMessage());
        }
    }
}
