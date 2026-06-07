@extends('layouts.app')

@section('title', $materi->judul)

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between">
                <h4><i class="bi bi-file-earmark-text text-info"></i> Detail Materi</h4>
                <div>
                    <a href="{{ route('dosen.materis.edit', $materi) }}" class="btn btn-sm btn-warning">Edit</a>
                    <a href="{{ route('dosen.materis.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <h3>{{ $materi->judul }}</h3>
                
                @if($materi->kelas)
                    <span class="badge bg-warning mb-3">
                        <i class="bi bi-folder-fill"></i> {{ $materi->kelas->nama }}
                    </span>
                @endif
                
                <span class="badge bg-{{ $materi->status == 'published' ? 'success' : 'secondary' }} mb-3 ms-1">
                    {{ ucfirst($materi->status) }}
                </span>

                <p class="text-muted mt-2">
                    <i class="bi bi-clock"></i> Dibuat: {{ $materi->created_at->format('d M Y, H:i') }}
                </p>

                @if($materi->deskripsi)
                    <div class="p-3 bg-light rounded mb-3">
                        {!! nl2br(e($materi->deskripsi)) !!}
                    </div>
                @endif

                @if($materi->file_materi)
                    <a href="{{ route('dosen.materis.download', $materi) }}" class="btn btn-info">
                        <i class="bi bi-download"></i> Download File
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection