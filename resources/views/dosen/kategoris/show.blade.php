@extends('layouts.app')

@section('title', 'kelas: ' . $kelas->nama)

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between">
                <h4><i class="bi bi-folder-fill text-warning"></i> {{ $kelas->nama }}</h4>
                <a href="{{ route('dosen.assignments.create') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-circle"></i> Tambah Tugas ke kelas Ini
                </a>
            </div>
            @if($kelas->deskripsi)
                <div class="card-body bg-light">
                    <p class="mb-0">{{ $kelas->deskripsi }}</p>
                </div>
            @endif
        </div>

        <h5 class="mb-3">Daftar Tugas dalam kelas Ini</h5>
        
        @forelse($assignments as $assignment)
            <div class="assignment-card mb-3 p-3">
                <h5>{{ $assignment->judul }}</h5>
                <p class="text-muted">Deadline: {{ $assignment->deadline->format('d M Y, H:i') }}</p>
                <a href="{{ route('dosen.assignments.show', $assignment) }}" class="btn btn-sm btn-info">Detail</a>
            </div>
        @empty
            <div class="alert alert-info">Belum ada tugas dalam kelas ini</div>
        @endforelse

        {{ $assignments->links() }}
    </div>
</div>
@endsection