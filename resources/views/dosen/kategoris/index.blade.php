@extends('layouts.app')

@section('title', 'kelas Mata Kuliah')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-folder-fill text-warning"></i> kelas Mata Kuliah
                </h4>
                <a href="{{ route('dosen.kelas.create') }}" class="btn btn-warning">
                    <i class="bi bi-plus-circle"></i> Tambah kelas
                </a>
            </div>
            <div class="card-body">
                @forelse($kelas as $kela)
                    <div class="assignment-card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5>
                                    <i class="bi bi-folder-fill text-warning"></i> 
                                    {{ $kela->nama }}
                                    <span class="badge bg-primary ms-2">{{ $kela->assignments_count }} Tugas</span>
                                </h5>
                                @if($kela->deskripsi)
                                    <p class="text-muted mb-0">{{ Str::limit($kela->deskripsi, 100) }}</p>
                                @endif
                            </div>
                            <div class="btn-group">
                                <a href="{{ route('dosen.kelas.show', $kela) }}" 
                                   class="btn btn-sm btn-info" title="Lihat">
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
                                            onclick="return confirm('Yakin hapus kelas ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-folder-x text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Belum Ada kelas</h5>
                        <p class="text-muted">Buat kelas untuk mengorganisir tugas</p>
                        <a href="{{ route('dosen.kelas.create') }}" class="btn btn-warning">
                            <i class="bi bi-plus-circle"></i> Buat kelas
                        </a>
                    </div>
                @endforelse

                {{ $kelas->links() }}
            </div>
        </div>
    </div>
</div>
@endsection