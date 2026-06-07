@extends('layouts.app')

@section('title', $materi->judul)

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between">
                <h4><i class="bi bi-file-earmark-text text-info"></i> Detail Materi</h4>
                <a href="{{ route('mahasiswa.materis.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <h3>{{ $materi->judul }}</h3>
                
                @if($materi->kelas)
                    <span class="badge bg-warning mb-2">
                        <i class="bi bi-folder-fill"></i> {{ $materi->kelas->nama }}
                    </span>
                @endif

                <div class="d-flex align-items-center gap-3 my-3 p-3 bg-light rounded">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" 
                         style="width: 45px; height: 45px; font-weight: 700;">
                        {{ strtoupper(substr($materi->dosen->name, 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ $materi->dosen->name }}</strong>
                        <br><small class="text-muted">Dosen</small>
                    </div>
                </div>

                <p class="text-muted">
                    <i class="bi bi-clock"></i> Dipublikasikan: {{ $materi->created_at->format('d M Y, H:i') }}
                </p>

                @if($materi->deskripsi)
                    <div class="p-3 bg-light rounded mb-3">
                        {!! nl2br(e($materi->deskripsi)) !!}
                    </div>
                @endif

                @if($materi->file_materi)
                    <a href="{{ route('mahasiswa.materis.download', $materi) }}" class="btn btn-info btn-lg">
                        <i class="bi bi-download"></i> Download Materi
                    </a>
                @else
                    <div class="alert alert-info">Tidak ada file untuk materi ini.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection