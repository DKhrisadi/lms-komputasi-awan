@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card animate__animated animate__fadeIn">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Tugas</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('dosen.assignments.update', $assignment) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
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
                                    {{ old('kelas_id', $assignment->kela_id) == $kela->id ? 'selected' : '' }}>
                                    📁 {{ $kela->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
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
                               value="{{ old('judul', $assignment->judul) }}" 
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
                                  rows="5">{{ old('deskripsi', $assignment->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- FILE TUGAS --}}
                    <div class="mb-3">
                        <label for="file_tugas" class="form-label">
                            <i class="bi bi-paperclip"></i> File Tugas (Kosongkan jika tidak ingin mengubah)
                        </label>
                        @if($assignment->file_tugas)
                            <div class="mb-2 p-2 bg-info bg-opacity-10 rounded">
                                <i class="bi bi-file-earmark"></i> 
                                File saat ini: 
                                <strong>{{ basename($assignment->file_tugas) }}</strong>
                            </div>
                        @endif
                        <input type="file" 
                               class="form-control @error('file_tugas') is-invalid @enderror" 
                               id="file_tugas" 
                               name="file_tugas"
                               accept=".pdf,.doc,.docx,.ppt,.pptx">
                        @error('file_tugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Format: PDF, DOC, DOCX, PPT, PPTX (Max: 10MB)</small>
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
                               value="{{ old('deadline', $assignment->deadline->format('Y-m-d\TH:i')) }}"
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
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Update Tugas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection