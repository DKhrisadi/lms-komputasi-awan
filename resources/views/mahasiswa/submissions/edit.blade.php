@extends('layouts.app')

@section('title', 'Revisi Pengumpulan')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card animate__animated animate__fadeIn">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-pencil"></i> Revisi Pengumpulan Tugas</h4>
            </div>
            <div class="card-body">
                {{-- INFO TUGAS --}}
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h5 class="mb-2">{{ $submission->assignment->judul }}</h5>
                        <p class="mb-1">
                            <strong>Dosen:</strong> {{ $submission->assignment->dosen->name }}
                        </p>
                        <p class="mb-1">
                            <strong>Deadline:</strong> 
                            {{ $submission->assignment->deadline->format('d M Y, H:i') }}
                        </p>
                        <p class="mb-1">
                            <strong>File saat ini:</strong> 
                            <span class="badge bg-info">{{ basename($submission->file_pengumpulan) }}</span>
                        </p>
                        <p class="mb-0">
                            <strong>Dikumpulkan:</strong> 
                            {{ $submission->created_at->format('d M Y, H:i') }}
                            @if($submission->isLate())
                                <span class="badge bg-warning">Terlambat</span>
                            @endif
                        </p>
                    </div>
                </div>

                <form action="{{ route('mahasiswa.submissions.update', $submission) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    {{-- FILE BARU --}}
                    <div class="mb-4">
                        <label for="file_pengumpulan" class="form-label">
                            <i class="bi bi-file-earmark-arrow-up text-primary"></i> 
                            Upload File Revisi <span class="text-danger">*</span>
                        </label>
                        <input type="file" 
                               class="form-control @error('file_pengumpulan') is-invalid @enderror" 
                               id="file_pengumpulan" 
                               name="file_pengumpulan"
                               accept=".pdf,.doc,.docx,.zip,.rar"
                               required>
                        @error('file_pengumpulan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Upload file baru untuk mengganti file sebelumnya. Format: PDF, DOC, DOCX, ZIP, RAR (Max: 10MB)
                        </small>
                    </div>

                    {{-- CATATAN --}}
                    <div class="mb-4">
                        <label for="catatan" class="form-label">
                            <i class="bi bi-sticky"></i> Catatan Revisi (Opsional)
                        </label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                  id="catatan" 
                                  name="catatan" 
                                  rows="3" 
                                  placeholder="Jelaskan perubahan yang dilakukan...">{{ old('catatan', $submission->catatan) }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PERINGATAN --}}
                    <div class="alert alert-warning border-start border-warning border-4">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <strong>Perhatian:</strong> File lama akan diganti dengan file baru. Pastikan file revisi sudah benar!
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('mahasiswa.assignments.show', $submission->assignment) }}" 
                           class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning btn-lg">
                            <i class="bi bi-save"></i> Simpan Revisi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection