@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h4 class="mb-0">
                    <i class="bi bi-list-check text-primary"></i> Daftar Tugas Tersedia
                </h4>
            </div>
            <div class="card-body">
                @forelse($assignments as $assignment)
                    <div class="assignment-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1">{{ $assignment->judul }}</h5>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-person-badge"></i> Dosen: {{ $assignment->dosen->name }}
                                </p>
                                <p class="mb-2">
                                    <i class="bi bi-calendar"></i> 
                                    Deadline: 
                                    <span class="badge bg-{{ $assignment->isDeadlinePassed() ? 'danger' : 'success' }}">
                                        {{ $assignment->deadline->format('d M Y, H:i') }}
                                    </span>
                                </p>
                                
                                {{-- Cek status pengumpulan mahasiswa ini --}}
                                @php
                                    $mySubmission = $assignment->submissions
                                        ->where('mahasiswa_id', auth()->id())
                                        ->first();
                                @endphp
                                
                                @if($mySubmission)
                                    <div class="alert alert-info mb-0">
                                        <strong>Status Pengumpulan:</strong><br>
                                        @if($mySubmission->status == 'submitted')
                                            <span class="badge bg-success">Terkumpul (Tepat Waktu)</span>
                                        @elseif($mySubmission->status == 'late')
                                            <span class="badge bg-warning">Terkumpul (Terlambat)</span>
                                        @elseif($mySubmission->status == 'graded')
                                            <span class="badge bg-primary">Sudah Dinilai - Nilai: {{ $mySubmission->nilai }}</span>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-danger mb-0">
                                        <i class="bi bi-exclamation-circle"></i> Belum mengumpulkan
                                    </p>
                                @endif
                            </div>
                            
                            <div class="text-end">
                                <a href="{{ route('mahasiswa.assignments.show', $assignment) }}" 
                                   class="btn btn-sm btn-info mb-1">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                
                                @if($mySubmission)
                                    {{-- Kalau sudah dinilai, tampilkan tombol lihat nilai --}}
                                    @if($mySubmission->isGraded())
                                        <a href="{{ route('mahasiswa.submissions.show', $mySubmission) }}" 
                                           class="btn btn-sm btn-primary mb-1">
                                            <i class="bi bi-star"></i> Lihat Nilai
                                        </a>
                                    @else
                                        {{-- Kalau belum dinilai, bisa revisi --}}
                                        @if($assignment->status == 'active')
                                            <a href="{{ route('mahasiswa.submissions.edit', $mySubmission) }}" 
                                               class="btn btn-sm btn-warning mb-1">
                                                <i class="bi bi-pencil"></i> Revisi
                                            </a>
                                        @endif
                                    @endif
                                @else
                                    {{-- Belum mengumpulkan & tugas masih aktif --}}
                                    @if($assignment->status == 'active')
                                        <a href="{{ route('mahasiswa.submissions.create', $assignment) }}" 
                                           class="btn btn-sm btn-success mb-1">
                                            <i class="bi bi-upload"></i> Kumpulkan
                                        </a>
                                    @else
                                        <span class="badge bg-secondary">Tugas Ditutup</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-journal-x text-muted" style="font-size: 4rem;"></i>
                        <h5 class="text-muted mt-3">Belum Ada Tugas</h5>
                        <p class="text-muted">Tunggu dosen memberikan tugas ya!</p>
                    </div>
                @endforelse

                <div class="d-flex justify-content-center mt-4">
                    {{ $assignments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection