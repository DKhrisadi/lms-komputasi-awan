@extends('layouts.app')

@section('title', 'Kumpulkan Tugas')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card animate__animated animate__fadeIn">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="bi bi-upload"></i> Kumpulkan Tugas</h4>
            </div>
            <div class="card-body">
                {{-- INFO TUGAS --}}
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h5 class="mb-2">{{ $assignment->judul }}</h5>
                        <p class="mb-1">
                            <strong><i class="bi bi-person-badge"></i> Dosen:</strong> 
                            {{ $assignment->dosen->name }}
                        </p>
                        <p class="mb-1">
                            <strong><i class="bi bi-calendar-event"></i> Deadline:</strong> 
                            <span class="badge bg-{{ $assignment->isDeadlinePassed() ? 'danger' : 'success' }}">
                                {{ $assignment->deadline->format('d M Y, H:i') }}
                            </span>
                        </p>
                        @if($assignment->deskripsi)
                            <p class="mb-0">
                                <strong><i class="bi bi-card-text"></i> Deskripsi:</strong><br>
                                {{ Str::limit($assignment->deskripsi, 200) }}
                            </p>
                        @endif
                    </div>
                </div>

                <form action="{{ route('mahasiswa.submissions.store', $assignment) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- FILE --}}
                    <div class="mb-4">
                        <label for="file_pengumpulan" class="form-label">
                            <i class="bi bi-file-earmark-arrow-up text-primary"></i> 
                            File Tugas <span class="text-danger">*</span>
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
                            Format yang diizinkan: PDF, DOC, DOCX, ZIP, RAR (Max: 10MB)
                        </small>
                    </div>

                    {{-- CATATAN --}}
                    <div class="mb-4">
                        <label for="catatan" class="form-label">
                            <i class="bi bi-sticky"></i> Catatan (Opsional)
                        </label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                  id="catatan" 
                                  name="catatan" 
                                  rows="3" 
                                  placeholder="Tulis catatan untuk dosen...">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PERINGATAN --}}
                    <div class="alert alert-warning border-start border-warning border-4">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <strong>Perhatian:</strong> Pastikan file yang diupload sudah benar. 
                        Anda hanya bisa mengumpulkan 1 kali.
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('mahasiswa.assignments.show', $assignment) }}" 
                           class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-send-fill"></i> Kumpulkan Tugas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection