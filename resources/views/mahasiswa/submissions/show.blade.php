@extends('layouts.app')

@section('title', 'Detail Nilai')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card animate__animated animate__fadeIn">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-star-fill text-warning"></i> Detail Penilaian
                </h4>
                <a href="{{ route('mahasiswa.assignments.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                {{-- INFO TUGAS --}}
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h5 class="mb-2">{{ $submission->assignment->judul }}</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1">
                                    <strong><i class="bi bi-person-badge"></i> Dosen:</strong> 
                                    {{ $submission->assignment->dosen->name }}
                                </p>
                                <p class="mb-1">
                                    <strong><i class="bi bi-calendar-check"></i> Dikumpulkan:</strong> 
                                    {{ $submission->created_at->format('d M Y, H:i') }}
                                    @if($submission->isLate())
                                        <span class="badge bg-warning">Terlambat</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1">
                                    <strong><i class="bi bi-file-earmark"></i> File:</strong>
                                    <a href="{{ asset('storage/' . $submission->file_pengumpulan) }}" 
                                       class="btn btn-sm btn-outline-info ms-1" target="_blank">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </p>
                                @if($submission->catatan)
                                    <p class="mb-0">
                                        <strong><i class="bi bi-sticky"></i> Catatan:</strong> 
                                        {{ $submission->catatan }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- NILAI --}}
                <div class="text-center mb-5 py-4">
                    <h6 class="text-muted mb-3">NILAI ANDA</h6>
                    
                    @php
                        $nilai = $submission->nilai;
                        if ($nilai >= 85) {
                            $colorClass = 'text-success';
                            $emoji = '🌟';
                            $predikat = 'Sangat Baik';
                        } elseif ($nilai >= 75) {
                            $colorClass = 'text-primary';
                            $emoji = '👍';
                            $predikat = 'Baik';
                        } elseif ($nilai >= 65) {
                            $colorClass = 'text-warning';
                            $emoji = '📚';
                            $predikat = 'Cukup';
                        } else {
                            $colorClass = 'text-danger';
                            $emoji = '💪';
                            $predikat = 'Perlu Perbaikan';
                        }
                    @endphp
                    
                    <div class="display-1 fw-bold {{ $colorClass }} mb-2">
                        {{ $nilai }}
                    </div>
                    
                    <span class="badge bg-{{ $nilai >= 75 ? 'success' : ($nilai >= 65 ? 'warning' : 'danger') }} fs-5 px-4 py-2">
                        {{ $emoji }} {{ $predikat }}
                    </span>
                    
                    {{-- Progress Bar --}}
                    <div class="mt-4 mx-auto" style="max-width: 300px;">
                        <div class="progress" style="height: 10px; border-radius: 10px;">
                            <div class="progress-bar bg-{{ $nilai >= 75 ? 'success' : ($nilai >= 65 ? 'warning' : 'danger') }}" 
                                 role="progressbar" 
                                 style="width: {{ $nilai }}%" 
                                 aria-valuenow="{{ $nilai }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        <small class="text-muted">{{ $nilai }}/100</small>
                    </div>
                </div>

                {{-- FEEDBACK --}}
                @if($submission->feedback)
                    <div class="card bg-info bg-opacity-10 border-info mb-4">
                        <div class="card-body">
                            <h6 class="text-info">
                                <i class="bi bi-chat-quote-fill"></i> Feedback dari Dosen:
                            </h6>
                            <p class="mb-0 fs-5">{{ $submission->feedback }}</p>
                        </div>
                    </div>
                @else
                    <div class="alert alert-secondary text-center">
                        <i class="bi bi-info-circle"></i> Belum ada feedback dari dosen.
                    </div>
                @endif

                {{-- TOMBOL KEMBALI --}}
                <div class="text-center mt-4">
                    <a href="{{ route('mahasiswa.assignments.index') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Tugas
                    </a>
                    <a href="{{ route('mahasiswa.assignments.show', $submission->assignment) }}" class="btn btn-outline-primary btn-lg ms-2">
                        <i class="bi bi-eye"></i> Lihat Detail Tugas
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection