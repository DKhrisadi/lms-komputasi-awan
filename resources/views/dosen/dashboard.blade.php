@extends('layouts.app')

@section('title', 'Dosen Dashboard')

@section('content')
{{-- HEADER --}}
<div class="dashboard-header animate__animated animate__fadeIn">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h4 class="mb-1">👨‍🏫 Selamat Datang, {{ auth()->user()->name }}!</h4>
            <p class="text-muted mb-0">Kelola tugas, kelas, dan penilaian mahasiswa</p>
        </div>
        <div class="col-md-4 text-end">
            <span class="badge bg-success fs-6">
                <i class="bi bi-person-badge-fill me-1"></i> {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
    </div>
</div>

{{-- STATS CARDS --}}
<div class="row g-4 mb-4 animate__animated animate__fadeInUp">
    <div class="col-md-3">
        <div class="stats-card bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalAssignments }}</div>
                    <div class="stats-label">Total Tugas</div>
                </div>
                <i class="bi bi-journal-text stats-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalSubmissions }}</div>
                    <div class="stats-label">Pengumpulan</div>
                </div>
                <i class="bi bi-inbox-fill stats-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card bg-info text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalKelas }}</div>
                    <div class="stats-label">kelas</div>
                </div>
                <i class="bi bi-folder-fill stats-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card bg-danger text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $uncategorizedAssignments }}</div>
                    <div class="stats-label">Belum Ada kelas</div>
                </div>
                <i class="bi bi-exclamation-triangle-fill stats-icon"></i>
            </div>
        </div>
    </div>
</div>

{{-- QUICK ACTIONS --}}
<div class="row g-4 mb-4 animate__animated animate__fadeInUp">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-lightning-charge-fill text-warning"></i> Aksi Cepat</h5>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('dosen.assignments.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle-fill"></i> Buat Tugas Baru
                    </a>
                    <a href="{{ route('dosen.assignments.index') }}" class="btn btn-outline-success">
                        <i class="bi bi-list-ul"></i> Semua Tugas
                    </a>
                    <a href="{{ route('dosen.kelas.create') }}" class="btn btn-warning">
                        <i class="bi bi-folder-plus"></i> Buat kelas
                    </a>
                    <a href="{{ route('dosen.kelas.index') }}" class="btn btn-outline-warning">
                        <i class="bi bi-folder-fill"></i> Semua kelas
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 animate__animated animate__fadeInUp">
    {{-- kelas SECTION --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-folder-fill text-warning"></i> kelas Saya
                </h5>
                <a href="{{ route('dosen.kelas.index') }}" class="btn btn-sm btn-outline-warning">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                @forelse($kelas as $kela)
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">
                                <i class="bi bi-folder-fill text-warning"></i> 
                                {{ $kela->nama }}
                            </h6>
                            <small class="text-muted">
                                {{ $kela->assignments_count }} tugas
                            </small>
                        </div>
                        <a href="{{ route('dosen.kelas.show', $kela) }}" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Lihat
                        </a>
                    </div>
                @empty
                    <div class="text-center py-3">
                        <i class="bi bi-folder-x text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">Belum ada kelas</p>
                        <a href="{{ route('dosen.kelas.create') }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-plus-circle"></i> Buat kelas
                        </a>
                    </div>
                @endforelse

                @if($totalKelas > 5)
                    <div class="text-center mt-3">
                        <a href="{{ route('dosen.kelas.index') }}" class="text-decoration-none">
                            + {{ $totalKelas - 5 }} kelas lainnya
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ANNOUNCEMENTS SECTION --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-megaphone-fill text-info"></i> Pengumuman Terbaru
                </h5>
            </div>
            <div class="card-body">
                @forelse($announcements as $announcement)
                    <div class="announcement-card p-3">
                        <h6 class="fw-bold mb-1">{{ $announcement->judul }}</h6>
                        <p class="text-muted mb-1">{{ Str::limit($announcement->isi, 100) }}</p>
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> {{ $announcement->created_at->diffForHumans() }}
                        </small>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-megaphone text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">Belum ada pengumuman</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection