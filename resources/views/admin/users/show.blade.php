@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-person-fill text-primary"></i> Detail User</h4>
                <div>
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-{{ $user->isAdmin() ? 'danger' : ($user->isDosen() ? 'success' : 'warning') }} text-white d-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width: 80px; height: 80px; font-size: 2rem; font-weight: 700;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h3>{{ $user->name }}</h3>
                    <span class="badge bg-{{ $user->isAdmin() ? 'danger' : ($user->isDosen() ? 'success' : 'warning') }} fs-6">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <table class="table table-bordered">
                    <tr>
                        <th width="150">Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>{{ ucfirst($user->role) }}</td>
                    </tr>
                    <tr>
                        <th>Terdaftar</th>
                        <td>{{ $user->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diupdate</th>
                        <td>{{ $user->updated_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>

                {{-- INFO KHUSUS DOSEN --}}
                @if($user->isDosen())
                    <h5 class="mt-4"><i class="bi bi-book-fill text-success"></i> Kelas yang Diajar</h5>
                    @forelse($user->kelas as $kelas)
                        <span class="badge bg-info me-1 mb-1">{{ $kelas->nama }} ({{ $kelas->kode }})</span>
                    @empty
                        <p class="text-muted">Belum ada kelas.</p>
                    @endforelse

                    <h5 class="mt-3"><i class="bi bi-journal-text text-primary"></i> Tugas Dibuat</h5>
                    <p>{{ $user->assignments->count() }} tugas</p>
                @endif

                {{-- INFO KHUSUS MAHASISWA --}}
                @if($user->isMahasiswa())
                    <h5 class="mt-4"><i class="bi bi-bookmark-check-fill text-warning"></i> Kelas Diikuti</h5>
                    @forelse($user->enrolledKelas as $kelas)
                        <span class="badge bg-info me-1 mb-1">{{ $kelas->nama }} ({{ $kelas->kode }})</span>
                    @empty
                        <p class="text-muted">Belum enroll kelas manapun.</p>
                    @endforelse
                @endif
            </div>
        </div>
    </div>
</div>
@endsection