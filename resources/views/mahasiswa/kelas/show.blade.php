@extends('layouts.app')

@section('title', 'Kelas: ' . $kela->nama)

@section('content')
<div class="row">
    <div class="col-md-8">
        {{-- INFO KELAS --}}
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between">
                <h4><i class="bi bi-book-fill text-success"></i> {{ $kela->nama }}</h4>
                <a href="{{ route('mahasiswa.kelas.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <h5><span class="badge bg-secondary fs-6">{{ $kela->kode }}</span></h5>
                
                <div class="d-flex align-items-center gap-3 my-3 p-3 bg-light rounded">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" 
                         style="width: 45px; height: 45px; font-weight: 700;">
                        {{ strtoupper(substr($kela->dosen->name, 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ $kela->dosen->name }}</strong>
                        <br><small class="text-muted">Dosen Pengajar</small>
                    </div>
                </div>

                @if($kela->deskripsi)
                    <div class="p-3 bg-light rounded mb-3">
                        {!! nl2br(e($kela->deskripsi)) !!}
                    </div>
                @endif
            </div>
        </div>

        {{-- TUGAS --}}
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-journal-text text-primary"></i> Tugas Terbaru</h5>
            </div>
            <div class="card-body">
                @forelse($kela->assignments as $assignment)
                    <div class="assignment-card p-2 mb-2">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $assignment->judul }}</strong>
                                <br>
                                <small class="text-muted">Deadline: {{ $assignment->deadline->format('d M Y, H:i') }}</small>
                            </div>
                            <a href="{{ route('mahasiswa.assignments.show', $assignment) }}" class="btn btn-sm btn-info">Lihat</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada tugas.</p>
                @endforelse
            </div>
        </div>

        {{-- MATERI --}}
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-file-earmark-text text-info"></i> Materi Terbaru</h5>
            </div>
            <div class="card-body">
                @forelse($kela->materis as $materi)
                    <div class="assignment-card p-2 mb-2">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $materi->judul }}</strong>
                                <br>
                                <small class="text-muted">{{ $materi->created_at->diffForHumans() }}</small>
                            </div>
                            <a href="{{ route('mahasiswa.materis.show', $materi) }}" class="btn btn-sm btn-info">Lihat</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada materi.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- SIDEBAR --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Status</h5>
            </div>
            <div class="card-body text-center">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                <h5 class="mt-2">Anda Terdaftar</h5>
                <p class="text-muted">Anda dapat mengakses semua materi dan tugas di kelas ini.</p>
                
                <form action="{{ route('mahasiswa.kelas.unenroll', $kela) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100"
                            onclick="return confirm('Keluar dari kelas ini?')">
                        <i class="bi bi-box-arrow-right"></i> Keluar dari Kelas
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection