@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-journal-text text-primary"></i> Daftar Tugas
                </h4>
                <a href="{{ route('dosen.assignments.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Buat Tugas Baru
                </a>
            </div>
            <div class="card-body">
                @forelse($assignments as $assignment)
                    <div class="assignment-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1">
                                    {{ $assignment->judul }}
                                    @if($assignment->kelas)
                                        <span class="badge bg-warning ms-1" title="kelas: {{ $assignment->kelas->nama }}">
                                            <i class="bi bi-folder-fill"></i> {{ $assignment->kelas->nama }}
                                        </span>
                                    @endif
                                    @if($assignment->status == 'closed')
                                        <span class="badge bg-danger ms-2">Ditutup</span>
                                    @else
                                        <span class="badge bg-success ms-2">Aktif</span>
                                    @endif
                                </h5>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-calendar"></i> 
                                    Deadline: {{ $assignment->deadline->format('d M Y, H:i') }}
                                    @if($assignment->isDeadlinePassed() && $assignment->status == 'active')
                                        <span class="badge bg-warning">Terlewat</span>
                                    @endif
                                </p>
                                <p class="text-muted mb-0">
                                    <i class="bi bi-people"></i> 
                                    {{ $assignment->totalSubmissions() }} mahasiswa telah mengumpulkan
                                </p>
                            </div>
                            <div class="btn-group">
                                <a href="{{ route('dosen.assignments.show', $assignment) }}" 
                                   class="btn btn-sm btn-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('dosen.assignments.edit', $assignment) }}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                {{-- TOGGLE STATUS BUTTON --}}
                                <form action="{{ route('dosen.assignments.toggle-status', $assignment) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    @if($assignment->status == 'active')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                title="Tutup Tugas"
                                                onclick="return confirm('Tutup tugas ini? Mahasiswa tidak bisa mengumpulkan lagi.')">
                                            <i class="bi bi-lock-fill"></i>
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-success" 
                                                title="Buka Kembali"
                                                onclick="return confirm('Buka kembali tugas ini?')">
                                            <i class="bi bi-unlock-fill"></i>
                                        </button>
                                    @endif
                                </form>
                                
                                {{-- DELETE --}}
                                <form action="{{ route('dosen.assignments.destroy', $assignment) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            title="Hapus"
                                            onclick="return confirm('Yakin hapus tugas ini? Semua pengumpulan akan ikut terhapus.')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-journal-x text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Belum Ada Tugas</h5>
                        <p class="text-muted">Buat tugas pertama Anda untuk mahasiswa</p>
                        <a href="{{ route('dosen.assignments.create') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Buat Tugas
                        </a>
                    </div>
                @endforelse

                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-4">
                    {{ $assignments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection