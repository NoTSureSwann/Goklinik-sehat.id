@extends('layouts.app')

@section('title', 'Knowledge Base RAG - Admin Panel')

@section('content')
<div class="animated-fade">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Knowledge Base (RAG)</h2>
            <p class="text-muted mb-0">Kelola sumber referensi medis (Jurnal/PDF) untuk kBot AI.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Admin Sub-Navigation -->
    <div class="card card-premium shadow-sm mb-4 p-3">
        <div class="nav nav-pills card-header-pills flex-column flex-md-row gap-2">
            <a class="nav-link text-dark fw-semibold" href="{{ route('admin.kbot.metrics') }}">
                <i class="fa-solid fa-chart-line me-1"></i> Metrik AI
            </a>
            <a class="nav-link bg-primary text-white fw-semibold" href="{{ route('admin.kbot.knowledge') }}">
                <i class="fa-solid fa-book-medical me-1"></i> Knowledge Base (RAG)
            </a>
            <a class="nav-link text-dark fw-semibold" href="{{ route('admin.laporan.ai_dataset') }}">
                <i class="fa-solid fa-database me-1"></i> AI Dataset (Anotasi)
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Upload Form -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Unggah Jurnal Medis Baru (PDF)</div>
                <div class="card-body">
                    <form action="{{ route('admin.kbot.knowledge.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Judul Referensi</label>
                            <input type="text" name="title" class="form-control" required placeholder="Cth: Pedoman Triase CDC">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">File PDF</label>
                            <input type="file" name="file" class="form-control" accept="application/pdf" required>
                            <small class="text-muted">Max ukuran file: 10MB.</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa-solid fa-upload me-1"></i> Unggah & Ekstrak Teks
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar Knowledge Base -->
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">Daftar Knowledge Base Tersimpan</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Judul</th>
                                    <th>Nama File</th>
                                    <th>Panjang Teks</th>
                                    <th>Ditambahkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($knowledgeBases as $index => $kb)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="fw-semibold">{{ $kb->title }}</td>
                                        <td><code>{{ $kb->file_name }}</code></td>
                                        <td>{{ number_format(strlen($kb->content)) }} karakter</td>
                                        <td>{{ $kb->created_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada referensi medis.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
