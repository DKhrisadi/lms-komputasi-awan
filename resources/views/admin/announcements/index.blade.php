@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Daftar Pengumuman</h4>
                <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Buat Pengumuman
                </a>
            </div>
            <div class="card-body">
                @if($announcements->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($announcements as $index => $announcement)
                                <tr>
                                    <td>{{ $announcements->firstItem() + $index }}</td>
                                    <td>{{ $announcement->judul }}</td>
                                    <td>
                                        @if($announcement->status == 'published')
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ $announcement->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.announcements.show', $announcement) }}" 
                                           class="btn btn-sm btn-info" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.announcements.edit', $announcement) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.announcements.destroy', $announcement) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Yakin hapus?')" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- Pagination --}}
                    {{ $announcements->links() }}
                @else
                    <div class="alert alert-info">
                        Belum ada pengumuman. 
                        <a href="{{ route('admin.announcements.create') }}">Buat pertama</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection