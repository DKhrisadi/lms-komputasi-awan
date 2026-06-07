@extends('layouts.app')

@section('title', 'Materi Pembelajaran')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h4 class="mb-0">
                    <i class="bi bi-book-fill text-info"></i> Materi Pembelajaran
                </h4>
            </div>
            <div class="card-body">
                @forelse($materis as $materi)
                    <div class="assignment-card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5>
                                    <i class="bi bi-file-earmark-text text-info"></i> 
                                    {{ $materi->judul }}
                                    @if($materi->kelas)
                                        <span class="badge bg-warning ms-1">
                                            <i class="bi bi-folder-fill"></i> {{ $materi->kelas->nama }}
                                        </span>
                                    @endif
                                </h5>
                                <p class="text-muted mb-1">
                                    <i class="bi bi-person-badge"></i> {{ $materi->dosen->name }}
                                </p>
                                @if($materi->deskripsi)
                                    <p class="text-muted mb-1">{{ Str::limit($materi->deskripsi, 120) }}</p>
                                @endif
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> {{ $materi->created_at->diffForHumans() }}
                                    @if($materi->file_materi)
                                        &bull; <i class="bi bi-paperclip"></i> Ada file
                                    @endif
                                </small>
                            </div>
                            <div>
                                <a href="{{ route('mahasiswa.materis.show', $materi) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                                @if($materi->file_materi)
                                    <a href="{{ route('mahasiswa.materis.download', $materi) }}" class="btn btn-sm btn-success">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-book text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Belum Ada Materi</h5>
                        <p class="text-muted">Dosen belum membagikan materi.</p>
                    </div>
                @endforelse

                {{ $materis->links() }}
            </div>
        </div>
    </div>
</div>
@endsection