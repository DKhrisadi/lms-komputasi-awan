@extends('layouts.app')

@section('title', 'Kelas: ' . $kela->nama)

@section('content')
<div class="row">
    {{-- INFO KELAS --}}
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-book-fill text-warning"></i> {{ $kela->nama }}
                </h4>
                <div>
                    <a href="{{ route('dosen.kelas.edit', $kela) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('dosen.kelas.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5>
                        <span class="badge bg-secondary fs-6">{{ $kela->kode }}</span>
                        @if($kela->status == 'active')
                            <span class="badge bg-success fs-6 ms-1">Aktif</span>
                        @else
                            <span class="badge bg-danger fs-6 ms-1">Nonaktif</span>
                        @endif
                    </h5>
                </div>

                @if($kela->deskripsi)
                    <div class="p-3 bg-light rounded mb-3">
                        {!! nl2br(e($kela->deskripsi)) !!}
                    </div>
                @endif

                <p class="text-muted">
                    <i class="bi bi-people"></i> {{ $kela->totalMahasiswa() }} mahasiswa terdaftar
                    &bull;
                    <i class="bi bi-clock"></i> Dibuat {{ $kela->created_at->diffForHumans() }}
                </p>

                {{-- TUGAS DALAM KELAS INI --}}
                <h5 class="mt-4 mb-3">
                    <i class="bi bi-journal-text text-primary"></i> Tugas ({{ $kela->assignments->count() }})
                </h5>
                @forelse($kela->assignments->take(5) as $assignment)
                    <div class="assignment-card p-2 mb-2">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $assignment->judul }}</strong>
                                <small class="text-muted ms-2">{{ $assignment->deadline->format('d M Y') }}</small>
                            </div>
                            <a href="{{ route('dosen.assignments.show', $assignment) }}" class="btn btn-sm btn-info">Lihat</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada tugas di kelas ini.</p>
                @endforelse

                {{-- MATERI DALAM KELAS INI --}}
                <h5 class="mt-4 mb-3">
                    <i class="bi bi-file-earmark-text text-info"></i> Materi ({{ $kela->materis->count() }})
                </h5>
                @forelse($kela->materis->take(5) as $materi)
                    <div class="assignment-card p-2 mb-2">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $materi->judul }}</strong>
                                @if($materi->status == 'draft')
                                    <span class="badge bg-secondary ms-1">Draft</span>
                                @endif
                            </div>
                            <a href="{{ route('dosen.materis.show', $materi) }}" class="btn btn-sm btn-info">Lihat</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada materi di kelas ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- DAFTAR MAHASISWA --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-people-fill"></i> Mahasiswa ({{ $kela->totalMahasiswa() }})
                </h5>
            </div>
            <div class="card-body">
                @forelse($kela->mahasiswas as $mhs)
                    <div class="d-flex align-items-center gap-2 mb-3 p-2 bg-light rounded">
                        <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center" 
                             style="width: 35px; height: 35px; font-weight: 700; font-size: 0.9rem;">
                            {{ strtoupper(substr($mhs->name, 0, 1)) }}
                        </div>
                        <div>
                            <strong>{{ $mhs->name }}</strong>
                            <br>
                            <small class="text-muted">{{ $mhs->email }}</small>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3">
                        <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">Belum ada mahasiswa yang enroll.</p>
                        <small class="text-muted">Bagikan kode kelas: <strong>{{ $kela->kode }}</strong></small>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection