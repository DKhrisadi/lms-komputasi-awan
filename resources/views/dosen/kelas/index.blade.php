@extends('layouts.app')

@section('title', 'Kelas Saya')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-book-fill text-warning"></i> Kelas Saya
                </h4>
                <a href="{{ route('dosen.kelas.create') }}" class="btn btn-warning">
                    <i class="bi bi-plus-circle"></i> Buat Kelas Baru
                </a>
            </div>
            <div class="card-body">
                @forelse($kelas as $kela)
                    <div class="assignment-card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5>
                                    <i class="bi bi-book-fill text-warning"></i> 
                                    {{ $kela->nama }}
                                    <span class="badge bg-secondary ms-2">{{ $kela->kode }}</span>
                                    @if($kela->status == 'active')
                                        <span class="badge bg-success ms-1">Aktif</span>
                                    @else
                                        <span class="badge bg-danger ms-1">Nonaktif</span>
                                    @endif
                                </h5>
                                @if($kela->deskripsi)
                                    <p class="text-muted mb-1">{{ Str::limit($kela->deskripsi, 100) }}</p>
                                @endif
                                <small class="text-muted">
                                    <i class="bi bi-people"></i> {{ $kela->mahasiswas_count }} mahasiswa
                                    &bull;
                                    <i class="bi bi-clock"></i> {{ $kela->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <div class="btn-group">
                                <a href="{{ route('dosen.kelas.show', $kela) }}" 
                                   class="btn btn-sm btn-info" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('dosen.kelas.edit', $kela) }}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('dosen.kelas.destroy', $kela) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin hapus kelas ini? Semua tugas dan materi di dalamnya akan kehilangan kelas.')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-book-x text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Belum Ada Kelas</h5>
                        <p class="text-muted">Buat kelas untuk mengorganisir tugas dan materi</p>
                        <a href="{{ route('dosen.kelas.create') }}" class="btn btn-warning">
                            <i class="bi bi-plus-circle"></i> Buat Kelas Pertama
                        </a>
                    </div>
                @endforelse

                <div class="d-flex justify-content-center mt-4">
                    {{ $kelas->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection