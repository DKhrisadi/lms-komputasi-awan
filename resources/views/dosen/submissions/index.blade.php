@extends('layouts.app')

@section('title', 'Pengumpulan Tugas')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Pengumpulan: {{ $assignment->judul }}</h4>
    </div>
    <div class="card-body">
        @if($submissions->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>File</th>
                            <th>Status</th>
                            <th>Nilai</th>
                            <th>Tanggal Kumpul</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $index => $submission)
                        <tr>
                            <td>{{ $submissions->firstItem() + $index }}</td>
                            <td>{{ $submission->mahasiswa->name }}</td>
                            <td>
                                <a href="{{ route('dosen.submissions.download', $submission) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            </td>
                            <td>
                                @if($submission->status == 'submitted')
                                    <span class="badge bg-success">Tepat Waktu</span>
                                @elseif($submission->status == 'late')
                                    <span class="badge bg-warning">Terlambat</span>
                                @else
                                    <span class="badge bg-primary">Sudah Dinilai</span>
                                @endif
                            </td>
                            <td>
                                @if($submission->nilai)
                                    <strong>{{ $submission->nilai }}</strong>
                                @else
                                    <span class="text-muted">Belum dinilai</span>
                                @endif
                            </td>
                            <td>{{ $submission->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ route('dosen.submissions.edit', $submission) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Nilai
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $submissions->links() }}
        @else
            <div class="alert alert-info">Belum ada mahasiswa yang mengumpulkan</div>
        @endif
    </div>
</div>
@endsection