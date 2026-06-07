@extends('layouts.app')

@section('title', 'Beri Nilai')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header bg-warning">
                <h4>Beri Nilai</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Mahasiswa:</strong> {{ $submission->mahasiswa->name }}
                </div>
                <div class="mb-3">
                    <strong>File:</strong> 
                    <a href="{{ route('dosen.submissions.download', $submission) }}" class="btn btn-sm btn-info">
                        <i class="bi bi-download"></i> Download
                    </a>
                </div>
                <div class="mb-3">
                    <strong>Catatan Mahasiswa:</strong>
                    <p>{{ $submission->catatan ?: 'Tidak ada catatan' }}</p>
                </div>

                <hr>

                <form action="{{ route('dosen.submissions.update', $submission) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="nilai" class="form-label">Nilai (0-100) *</label>
                        <input type="number" 
                               class="form-control @error('nilai') is-invalid @enderror" 
                               id="nilai" 
                               name="nilai" 
                               min="0" 
                               max="100" 
                               value="{{ old('nilai', $submission->nilai) }}"
                               required>
                        @error('nilai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="feedback" class="form-label">Feedback</label>
                        <textarea class="form-control @error('feedback') is-invalid @enderror" 
                                  id="feedback" 
                                  name="feedback" 
                                  rows="3">{{ old('feedback', $submission->feedback) }}</textarea>
                        @error('feedback')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Simpan Nilai
                    </button>
                    <a href="{{ route('dosen.submissions.index', $submission->assignment) }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection