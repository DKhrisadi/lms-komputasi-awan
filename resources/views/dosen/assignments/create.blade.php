@extends('layouts.app')

@section('title', 'Buat Tugas Baru')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card animate__animated animate__fadeIn">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Buat Tugas Baru</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('dosen.assignments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- kelas --}}
                    <div class="mb-3">
                        <label for="kelas_id" class="form-label">
                            <i class="bi bi-folder-fill text-warning"></i> kelas Mata Kuliah
                        </label>
                        <select class="form-select @error('kelas_id') is-invalid @enderror" 
                                id="kelas_id" 
                                name="kelas_id">
                            <option value="">-- Tanpa kelas --</option>
                            @foreach($kelas as $kela)
                                <option value="{{ $kela->id }}" 
                                    {{ old('kelas_id') == $kela->id ? 'selected' : '' }}>
                                    📁 {{ $kela->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Pilih kelas untuk mengelompokkan tugas. 
                            <a href="{{ route('dosen.kelas.create') }}" target="_blank" class="text-decoration-none">
                                <i class="bi bi-plus-circle"></i> Buat kelas baru
                            </a>
                        </small>
                    </div>

                    {{-- JUDUL --}}
                    <div class="mb-3">
                        <label for="judul" class="form-label">
                            Judul Tugas <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('judul') is-invalid @enderror" 
                               id="judul" 
                               name="judul" 
                               value="{{ old('judul') }}" 
                               placeholder="Masukkan judul tugas"
                               required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Tugas</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="5" 
                                  placeholder="Jelaskan detail tugas...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- FILE TUGAS --}}
                    <div class="mb-3">
                        <label for="file_tugas" class="form-label">
                            <i class="bi bi-paperclip"></i> File Tugas (Opsional)
                        </label>
                        <input type="file" 
                               class="form-control @error('file_tugas') is-invalid @enderror" 
                               id="file_tugas" 
                               name="file_tugas"
                               accept=".pdf,.doc,.docx,.ppt,.pptx">
                        @error('file_tugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Format: PDF, DOC, DOCX, PPT, PPTX (Max: 10MB)
                        </small>
                    </div>

                    {{-- DEADLINE --}}
                    <div class="mb-3">
                        <label for="deadline" class="form-label">
                            <i class="bi bi-calendar-event"></i> Deadline <span class="text-danger">*</span>
                        </label>
                        <input type="datetime-local" 
                               class="form-control @error('deadline') is-invalid @enderror" 
                               id="deadline" 
                               name="deadline" 
                               value="{{ old('deadline') }}"
                               required>
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dosen.assignments.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan Tugas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection