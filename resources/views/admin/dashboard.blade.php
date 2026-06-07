@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
{{-- HEADER --}}
<div class="dashboard-header animate__animated animate__fadeIn">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h4 class="mb-1">👋 Selamat Datang, {{ auth()->user()->name }}!</h4>
            <p class="text-muted mb-0">Kelola semua aktivitas LMS dari sini</p>
        </div>
        <div class="col-md-4 text-end">
            <span class="badge bg-danger fs-6">
                <i class="bi bi-shield-lock-fill me-1"></i> {{ ucfirst(auth()->user()->role) }}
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
                    <div class="stats-number">{{ $totalAnnouncements }}</div>
                    <div class="stats-label">Total Pengumuman</div>
                </div>
                <i class="bi bi-megaphone-fill stats-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalUsers }}</div>
                    <div class="stats-label">Total Pengguna</div>
                </div>
                <i class="bi bi-people-fill stats-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card bg-info text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalDosen }}</div>
                    <div class="stats-label">Dosen</div>
                </div>
                <i class="bi bi-person-badge-fill stats-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card bg-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalMahasiswa }}</div>
                    <div class="stats-label">Mahasiswa</div>
                </div>
                <i class="bi bi-mortarboard-fill stats-icon"></i>
            </div>
        </div>
    </div>
</div>

{{-- QUICK ACTIONS --}}
<div class="row g-4 mb-4 animate__animated animate__fadeInUp">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-lightning-charge-fill text-warning"></i> Quick Actions</h5>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle-fill"></i> Buat Pengumuman
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-list-ul"></i> Semua Pengumuman
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-success">
                        <i class="bi bi-people-fill"></i> Manajemen User
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-outline-success">
                        <i class="bi bi-person-plus-fill"></i> Tambah User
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
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-megaphone-fill text-primary"></i> Pengumuman Terbaru
                </h5>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                @forelse($announcements as $announcement)
                    <div class="announcement-card p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1 fw-bold">{{ $announcement->judul }}</h6>
                                <p class="text-muted mb-1">{{ Str::limit($announcement->isi, 100) }}</p>
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> {{ $announcement->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <div>
                                @if($announcement->status == 'published')
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-megaphone text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">Belum ada pengumuman</p>
                        <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Buat Pengumuman Pertama
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection