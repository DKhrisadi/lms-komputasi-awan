@extends('layouts.app')

@section('title', 'Materi Saya')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-book-fill text-info"></i> Materi Saya
                </h4>
                <a href="{{ route('dosen.materis.create') }}" class="btn btn-info">
                    <i class="bi bi-plus-circle"></i> Tambah Materi
                </a>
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
                                    @if($materi->status == 'draft')
                                        <span class="badge bg-secondary ms-1">Draft</span>
                                    @else
                                        <span class="badge bg-success ms-1">Published</span>
                                    @endif
                                </h5>
                                @if($materi->deskripsi)
                                    <p class="text-muted mb-1">{{ Str::limit($materi->deskripsi, 100) }}</p>
                                @endif
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> {{ $materi->created_at->diffForHumans() }}
                                    @if($materi->file_materi)
                                        &bull; <i class="bi bi-paperclip"></i> Ada file
                                    @endif
                                </small>
                            </div>
                            <div class="btn-group">
                                <a href="{{ route('dosen.materis.show', $materi) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('dosen.materis.edit', $materi) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('dosen.materis.destroy', $materi) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Hapus materi ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-book text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Belum Ada Materi</h5>
                        <p class="text-muted">Bagikan materi pembelajaran untuk mahasiswa</p>
                        <a href="{{ route('dosen.materis.create') }}" class="btn btn-info">
                            <i class="bi bi-plus-circle"></i> Tambah Materi
                        </a>
                    </div>
                @endforelse

                {{ $materis->links() }}
            </div>
        </div>
    </div>
</div>
@endsection