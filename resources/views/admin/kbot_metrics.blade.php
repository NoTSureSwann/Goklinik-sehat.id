@extends('layouts.app')

@section('title', 'Metrik kBot AI - Admin Panel')

@section('content')
<div class="animated-fade">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Metrik Kinerja kBot AI</h2>
            <p class="text-muted mb-0">Pantau akurasi, feedback pasien, dan kualitas model AI.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Admin Sub-Navigation -->
    <div class="card card-premium shadow-sm mb-4 p-3">
        <div class="nav nav-pills card-header-pills flex-column flex-md-row gap-2">
            <a class="nav-link bg-primary text-white fw-semibold" href="{{ route('admin.kbot.metrics') }}">
                <i class="fa-solid fa-chart-line me-1"></i> Metrik AI
            </a>
            <a class="nav-link text-dark fw-semibold" href="{{ route('admin.kbot.knowledge') }}">
                <i class="fa-solid fa-book-medical me-1"></i> Knowledge Base (RAG)
            </a>
            <a class="nav-link text-dark fw-semibold" href="{{ route('admin.laporan.ai_dataset') }}">
                <i class="fa-solid fa-database me-1"></i> AI Dataset (Anotasi)
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Akurasi -->
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center h-100 p-3">
                <div class="text-success mb-2">
                    <i class="fa-solid fa-bullseye fa-3x"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $metrics['accuracy_rate'] }}%</h3>
                <p class="text-muted mb-0">Tingkat Akurasi (RLHF)</p>
            </div>
        </div>
        <!-- Total Feedback -->
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center h-100 p-3">
                <div class="text-primary mb-2">
                    <i class="fa-solid fa-comments fa-3x"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $metrics['total_feedback'] }}</h3>
                <p class="text-muted mb-0">Total Interaksi Dinilai</p>
            </div>
        </div>
        <!-- Thumbs Up -->
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center h-100 p-3">
                <div class="text-success mb-2">
                    <i class="fa-solid fa-thumbs-up fa-3x"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $metrics['thumbs_up'] }}</h3>
                <p class="text-muted mb-0">Sesuai (Akurat)</p>
            </div>
        </div>
        <!-- Thumbs Down -->
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm text-center h-100 p-3">
                <div class="text-danger mb-2">
                    <i class="fa-solid fa-thumbs-down fa-3x"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ $metrics['thumbs_down'] }}</h3>
                <p class="text-muted mb-0">Tidak Sesuai (Perlu Anotasi)</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Chart -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Distribusi Kepuasan Pasien</div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    @if($metrics['total_feedback'] > 0)
                        <img src="https://quickchart.io/chart?c={type:'pie',data:{labels:['Akurat','Tidak Akurat'],datasets:[{data:[{{ $metrics['thumbs_up'] }},{{ $metrics['thumbs_down'] }}],backgroundColor:['#198754','#dc3545']}]}}" alt="Pie Chart" class="img-fluid" style="max-height: 250px;">
                    @else
                        <p class="text-muted">Belum ada data feedback dari pasien.</p>
                    @endif
                </div>
            </div>
        </div>
        <!-- Informasi A/B Testing -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Status Sistem & A/B Testing</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <strong>Status RAG Engine</strong>
                            <span class="badge bg-success rounded-pill">Aktif (TF-IDF)</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <strong>A/B Testing Mode</strong>
                            <span class="badge bg-primary rounded-pill">Aktif (50:50)</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <strong>Model v1 (Rule-based)</strong>
                            <span class="text-muted">Fallback PHP</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <strong>Model v2 (Groq LLM)</strong>
                            <span class="text-muted">Llama-3.3-70b-versatile</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <strong>Emotion Detection</strong>
                            <span class="badge bg-success rounded-pill">Aktif</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
