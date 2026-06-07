@extends('layouts.app')

@section('title', 'Detail Pengumuman')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4>{{ $announcement->judul }}</h4>
                <div>
                    <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-sm btn-warning">Edit</a>
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <p>
                    <strong>Status:</strong> 
                    @if($announcement->status == 'published')
                        <span class="badge bg-success">Published</span>
                    @else
                        <span class="badge bg-secondary">Draft</span>
                    @endif
                </p>
                <p><strong>Dibuat:</strong> {{ $announcement->created_at->format('d M Y, H:i') }}</p>
                <hr>
                <p>{{ $announcement->isi }}</p>
            </div>
        </div>
    </div>
</div>
@endsection