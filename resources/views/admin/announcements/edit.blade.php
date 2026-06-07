@extends('layouts.app')

@section('title', 'Edit Pengumuman')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-warning">
                <h4>Edit Pengumuman</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul *</label>
                        <input type="text" 
                               class="form-control @error('judul') is-invalid @enderror" 
                               id="judul" 
                               name="judul" 
                               value="{{ old('judul', $announcement->judul) }}" 
                               required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="isi" class="form-label">Isi *</label>
                        <textarea class="form-control @error('isi') is-invalid @enderror" 
                                  id="isi" 
                                  name="isi" 
                                  rows="5" 
                                  required>{{ old('isi', $announcement->isi) }}</textarea>
                        @error('isi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control @error('status') is-invalid @enderror" 
                                id="status" 
                                name="status">
                            <option value="published" {{ $announcement->status == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ $announcement->status == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection