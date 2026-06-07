@extends('layouts.app')

@section('title', 'Buat Kelas Baru')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card animate__animated animate__fadeIn">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Buat Kelas Baru</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('dosen.kelas.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            <i class="bi bi-book"></i> Nama Kelas <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" 
                               name="nama" 
                               value="{{ old('nama') }}" 
                               placeholder="Contoh: Matematika Dasar"
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kode" class="form-label">
                            <i class="bi bi-hash"></i> Kode Kelas <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('kode') is-invalid @enderror" 
                               id="kode" 
                               name="kode" 
                               value="{{ old('kode') }}" 
                               placeholder="Contoh: MATH101"
                               required>
                        @error('kode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Kode unik untuk identifikasi kelas. Contoh: MATH101, PHYS202</small>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">
                            <i class="bi bi-card-text"></i> Deskripsi
                        </label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="4" 
                                  placeholder="Jelaskan tentang kelas ini...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dosen.kelas.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Simpan Kelas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection