<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;

class MateriController extends Controller
{
    /**
     * Tampilkan daftar materi yang published
     */
    public function index()
    {
        $enrolledKelasIds = auth()->user()->enrolledKelas()->pluck('kelas_id')->toArray();
        
        $materis = Materi::whereIn('kelas_id', $enrolledKelasIds)
            ->where('status', 'published')
            ->with(['dosen', 'kelas'])
            ->latest()
            ->paginate(12);
        
        return view('mahasiswa.materis.index', compact('materis'));
    }

    /**
     * Detail materi
     */
    public function show(Materi $materi)
    {
        // Hanya bisa lihat materi yang published
        if ($materi->status !== 'published') {
            abort(404);
        }

        return view('mahasiswa.materis.show', compact('materi'));
    }

    /**
     * Download file materi
     */
    public function download(Materi $materi)
    {
        if ($materi->status !== 'published') {
            abort(404);
        }

        if (!$materi->file_materi) {
            return back()->with('error', 'Tidak ada file!');
        }

        return \Storage::disk('public')->download($materi->file_materi);
    }
}