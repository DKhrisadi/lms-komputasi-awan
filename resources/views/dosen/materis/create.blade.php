@extends('layouts.app')

@section('title', 'Tambah Materi')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card animate__animated animate__fadeIn">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Materi Baru</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('dosen.materis.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- BARU --}}
                    <div class="mb-3">
                        <label for="kelas_id" class="form-label">
                            <i class="bi bi-book-fill text-warning"></i> Kelas
                        </label>
                        <select class="form-select @error('kelas_id') is-invalid @enderror" 
                                id="kelas_id" name="kelas_id">
                            <option value="">-- Tanpa Kelas --</option>
                            @foreach($kelas as $kela)
                                <option value="{{ $kela->id }}" {{ old('kelas_id') == $kela->id ? 'selected' : '' }}>
                                    📚 {{ $kela->nama }} ({{ $kela->kode }})
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- JUDUL --}}
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Materi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                               id="judul" name="judul" value="{{ old('judul') }}" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- FILE MATERI --}}
                    <div class="mb-3">
                        <label for="file_materi" class="form-label">
                            <i class="bi bi-paperclip"></i> File Materi (Opsional)
                        </label>
                        <input type="file" class="form-control @error('file_materi') is-invalid @enderror" 
                               id="file_materi" name="file_materi"
                               accept=".pdf,.doc,.docx,.ppt,.pptx">
                        @error('file_materi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Format: PDF, DOC, DOCX, PPT, PPTX (Max: 20MB)</small>
                    </div>

                    {{-- STATUS --}}
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                        <small class="text-muted">Draft: hanya Anda yang bisa lihat. Published: mahasiswa bisa lihat.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dosen.materis.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-info">
                            <i class="bi bi-save"></i> Simpan Materi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection