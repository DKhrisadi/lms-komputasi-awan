@extends('layouts.app')

@section('title', 'Detail Tugas: ' . $assignment->judul)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4 animate__animated animate__fadeIn">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-eye text-info"></i> Detail Tugas</h4>
                <a href="{{ route('mahasiswa.assignments.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <h3 class="mb-3">
                    {{ $assignment->judul }}
                    @if($assignment->kelas)
                        <span class="badge bg-warning fs-6 ms-2">
                            <i class="bi bi-folder-fill"></i> {{ $assignment->kelas->nama }}
                        </span>
                    @endif
                </h3>
                
                <div class="d-flex align-items-center gap-3 mb-3 p-3 bg-light rounded">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" 
                         style="width: 45px; height: 45px; font-weight: 700; font-size: 1.1rem;">
                        {{ strtoupper(substr($assignment->dosen->name, 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ $assignment->dosen->name }}</strong>
                        <br><small class="text-muted">Dosen Pengampu</small>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Deadline:</strong>
                        <span class="badge bg-{{ $assignment->isDeadlinePassed() ? 'danger' : 'success' }}">
                            {{ $assignment->deadline->format('d M Y, H:i') }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong>
                        @if($assignment->status == 'active')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Ditutup</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Deskripsi:</strong>
                    <div class="p-3 bg-light rounded mt-2">
                        {!! nl2br(e($assignment->deskripsi ?: 'Tidak ada deskripsi')) !!}
                    </div>
                </div>

                @if($assignment->file_tugas)
                    <a href="{{ route('mahasiswa.assignments.download', $assignment) }}" class="btn btn-info">
                        <i class="bi bi-download"></i> Download File
                    </a>
                @endif

                {{-- STATUS PENGUMPULAN --}}
                @if($existingSubmission)
                    <div class="alert alert-info mt-4">
                        <h6><i class="bi bi-check-circle-fill"></i> Status Pengumpulan</h6>
                        <p>Status: 
                            @if($existingSubmission->status == 'submitted')
                                <span class="badge bg-success">Terkumpul</span>
                            @elseif($existingSubmission->status == 'late')
                                <span class="badge bg-warning">Terlambat</span>
                            @else
                                <span class="badge bg-primary">Dinilai: {{ $existingSubmission->nilai }}</span>
                            @endif
                        </p>
                        @if($existingSubmission->isGraded())
                            <a href="{{ route('mahasiswa.submissions.show', $existingSubmission) }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-star-fill"></i> Lihat Nilai
                            </a>
                        @elseif($assignment->status == 'active')
                            <a href="{{ route('mahasiswa.submissions.edit', $existingSubmission) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Revisi
                            </a>
                        @endif
                    </div>
                @else
                    @if($assignment->status == 'active')
                        <a href="{{ route('mahasiswa.submissions.create', $assignment) }}" class="btn btn-success btn-lg w-100 mt-4">
                            <i class="bi bi-upload"></i> Kumpulkan Tugas
                        </a>
                    @else
                        <div class="alert alert-danger mt-4">Tugas sudah ditutup.</div>
                    @endif
                @endif
            </div>
        </div>

        {{-- KOMENTAR --}}
        <div class="card animate__animated animate__fadeIn">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-chat-dots-fill text-primary"></i> 
                    Diskusi ({{ $assignment->komentars()->whereNull('parent_id')->count() }})
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('komentar.store', $assignment) }}" method="POST" class="mb-4">
                    @csrf
                    <textarea class="form-control mb-2" name="isi" rows="3" 
                              placeholder="Tulis pertanyaan...">{{ old('isi') }}</textarea>
                    @error('isi')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send-fill"></i> Kirim
                    </button>
                </form>

                @php
                    $komentars = $assignment->komentars()->whereNull('parent_id')->latest()->get();
                @endphp

                @forelse($komentars as $komentar)
                    <div class="card bg-light mb-3 border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-{{ $komentar->user->isDosen() ? 'success' : 'warning' }} text-white d-flex align-items-center justify-content-center" 
                                         style="width: 35px; height: 35px; font-weight: 700; font-size: 0.9rem;">
                                        {{ strtoupper(substr($komentar->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $komentar->user->name }}</strong>
                                        <span class="badge bg-{{ $komentar->user->isDosen() ? 'success' : 'warning' }} ms-1">
                                            {{ $komentar->user->isDosen() ? 'Dosen' : 'Mhs' }}
                                        </span>
                                        <br><small class="text-muted">{{ $komentar->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                @if($komentar->user_id === auth()->id())
                                    <form action="{{ route('komentar.destroy', $komentar) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Hapus?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <p class="mb-2">{{ $komentar->isi }}</p>
                            
                            <button class="btn btn-sm btn-link text-decoration-none" 
                                    onclick="toggleReplyForm('reply-{{ $komentar->id }}')">
                                <i class="bi bi-reply-fill"></i> Balas
                            </button>

                            <div id="reply-{{ $komentar->id }}" style="display: none;" class="mt-2">
                                <form action="{{ route('komentar.store', $assignment) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $komentar->id }}">
                                    <textarea class="form-control mb-2" name="isi" rows="2" 
                                              placeholder="Tulis balasan..."></textarea>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-reply-fill"></i> Balas
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            onclick="toggleReplyForm('reply-{{ $komentar->id }}')">
                                        Batal
                                    </button>
                                </form>
                            </div>

                            @if($komentar->replies->count() > 0)
                                <div class="ms-4 mt-3">
                                    @foreach($komentar->replies as $reply)
                                        <div class="d-flex align-items-start gap-2 mb-2 p-2 bg-white rounded border-start border-primary border-3">
                                            <div class="rounded-circle bg-{{ $reply->user->isDosen() ? 'success' : 'warning' }} text-white d-flex align-items-center justify-content-center flex-shrink-0" 
                                                 style="width: 25px; height: 25px; font-size: 0.7rem; font-weight: 700;">
                                                {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <strong>{{ $reply->user->name }}</strong>
                                                <small class="text-muted ms-1">{{ $reply->created_at->diffForHumans() }}</small>
                                                <p class="mb-0 mt-1">{{ $reply->isi }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-chat-square-text text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">Belum ada diskusi.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- SIDEBAR --}}
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h5>
            </div>
            <div class="card-body">
                <p><strong>Dosen:</strong> {{ $assignment->dosen->name }}</p>
                <p><strong>Deadline:</strong> {{ $assignment->deadline->format('d M Y, H:i') }}</p>
                <p><strong>Status:</strong> 
                    @if($assignment->status == 'active')
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-danger">Ditutup</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-{{ $existingSubmission ? 'success' : 'warning' }} text-white">
                <h5 class="mb-0">Status Anda</h5>
            </div>
            <div class="card-body text-center">
                @if($existingSubmission)
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    <h5 class="mt-2">Sudah Mengumpulkan</h5>
                    @if($existingSubmission->isGraded())
                        <a href="{{ route('mahasiswa.submissions.show', $existingSubmission) }}" class="btn btn-primary w-100 mt-2">
                            <i class="bi bi-star-fill"></i> Lihat Nilai
                        </a>
                    @endif
                @else
                    <i class="bi bi-exclamation-circle-fill text-warning" style="font-size: 4rem;"></i>
                    <h5 class="mt-2">Belum Mengumpulkan</h5>
                    @if($assignment->status == 'active')
                        <a href="{{ route('mahasiswa.submissions.create', $assignment) }}" class="btn btn-success w-100 mt-2">
                            <i class="bi bi-upload"></i> Kumpulkan
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleReplyForm(id) {
        const form = document.getElementById(id);
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }
</script>
@endpush