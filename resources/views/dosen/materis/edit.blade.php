@extends('layouts.app')

@section('title', 'Edit Materi')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Materi</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('dosen.materis.update', $materi) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <div class="mb-3">
                        <label for="kelas_id" class="form-label">kelas</label>
                        <select name="kelas_id" id="kelas_id" class="form-select">
                            <option value="">-- Tanpa Kelas --</option>
                            @foreach($kelas as $kela)
                                <option value="{{ $kela->id }}" 
                                    {{ old('kelas_id', $materi->kelas_id) == $kela->id ? 'selected' : '' }}>
                                    📚 {{ $kela->nama }} ({{ $kela->kode }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul *</label>
                        <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                               id="judul" name="judul" value="{{ old('judul', $materi->judul) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="file_materi" class="form-label">File Materi</label>
                        @if($materi->file_materi)
                            <div class="mb-2 p-2 bg-info bg-opacity-10 rounded">
                                File saat ini: <strong>{{ basename($materi->file_materi) }}</strong>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('file_materi') is-invalid @enderror" 
                               id="file_materi" name="file_materi">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah</small>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                            <option value="published" {{ old('status', $materi->status) == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ old('status', $materi->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dosen.materis.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection