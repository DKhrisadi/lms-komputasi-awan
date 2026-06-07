@extends('layouts.app')

@section('title', 'Kelas')

@section('content')
<div class="row">
    <div class="col-md-12">
        {{-- KELAS SAYA --}}
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">
                    <i class="bi bi-bookmark-check-fill"></i> Kelas Saya
                </h4>
            </div>
            <div class="card-body">
                @forelse($myKelas as $kela)
                    <div class="assignment-card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5>
                                    <i class="bi bi-book-fill text-success"></i> 
                                    {{ $kela->nama }}
                                    <span class="badge bg-secondary ms-2">{{ $kela->kode }}</span>
                                </h5>
                                <p class="text-muted mb-1">
                                    <i class="bi bi-person-badge"></i> Dosen: {{ $kela->dosen->name }}
                                    &bull;
                                    <i class="bi bi-people"></i> {{ $kela->mahasiswas_count }} mahasiswa
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('mahasiswa.kelas.show', $kela) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Buka
                                </a>
                                <form action="{{ route('mahasiswa.kelas.unenroll', $kela) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Keluar dari kelas ini?')">
                                        <i class="bi bi-box-arrow-right"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-bookmark-x text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">Anda belum enroll ke kelas manapun.</p>
                        <p class="text-muted">Scroll ke bawah untuk melihat kelas yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- KELAS TERSEDIA --}}
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">
                    <i class="bi bi-compass-fill"></i> Kelas Tersedia
                </h4>
            </div>
            <div class="card-body">
                @forelse($availableKelas as $kela)
                    <div class="assignment-card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5>
                                    <i class="bi bi-book"></i> 
                                    {{ $kela->nama }}
                                    <span class="badge bg-secondary ms-2">{{ $kela->kode }}</span>
                                </h5>
                                <p class="text-muted mb-1">
                                    <i class="bi bi-person-badge"></i> Dosen: {{ $kela->dosen->name }}
                                    &bull;
                                    <i class="bi bi-people"></i> {{ $kela->mahasiswas_count }} mahasiswa
                                </p>
                                @if($kela->deskripsi)
                                    <p class="text-muted mb-1">{{ Str::limit($kela->deskripsi, 100) }}</p>
                                @endif
                            </div>
                            <form action="{{ route('mahasiswa.kelas.enroll', $kela) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-box-arrow-in-right"></i> Enroll
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-compass text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">Tidak ada kelas tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection