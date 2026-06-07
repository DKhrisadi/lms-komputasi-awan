@extends('layouts.app')

@section('title', 'Mahasiswa Dashboard')

@section('content')
{{-- HEADER --}}
<div class="dashboard-header animate__animated animate__fadeIn">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h4 class="mb-1">🎓 Selamat Datang, {{ auth()->user()->name }}!</h4>
            <p class="text-muted mb-0">Jangan lupa kumpulkan tugas tepat waktu!</p>
        </div>
        <div class="col-md-4 text-end">
            <span class="badge bg-warning fs-6">
                <i class="bi bi-mortarboard-fill me-1"></i> {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
    </div>
</div>

{{-- STATS CARDS --}}
<div class="row g-4 mb-4 animate__animated animate__fadeInUp">
    <div class="col-md-4">
        <div class="stats-card bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalAssignments }}</div>
                    <div class="stats-label">Tugas Tersedia</div>
                </div>
                <i class="bi bi-journal-check stats-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalSubmissions }}</div>
                    <div class="stats-label">Sudah Dikumpulkan</div>
                </div>
                <i class="bi bi-check-circle-fill stats-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card bg-danger text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $pendingAssignments }}</div>
                    <div class="stats-label">Belum Dikumpulkan</div>
                </div>
                <i class="bi bi-exclamation-circle-fill stats-icon"></i>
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
                    <a href="{{ route('mahasiswa.assignments.index') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-list-check"></i> Lihat Semua Tugas
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ANNOUNCEMENTS --}}
<div class="row g-4 animate__animated animate__fadeInUp">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-megaphone-fill text-info"></i> Pengumuman Terbaru
                </h5>
            </div>
            <div class="card-body">
                @forelse($announcements as $announcement)
                    <div class="announcement-card p-3">
                        <h6 class="fw-bold mb-1">
                            <i class="bi bi-pin-angle-fill text-primary"></i> {{ $announcement->judul }}
                        </h6>
                        <p class="text-muted mb-1">{{ Str::limit($announcement->isi, 120) }}</p>
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> {{ $announcement->created_at->diffForHumans() }}
                            &bull; <i class="bi bi-person"></i> Admin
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