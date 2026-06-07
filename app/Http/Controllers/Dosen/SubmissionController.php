<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    /**
     * Tampilkan semua pengumpulan untuk tugas tertentu
     */
    public function index(Assignment $assignment)
    {
        // Cek apakah dosen ini pemilik tugas
        if ($assignment->dosen_id !== auth()->id()) {
            abort(403);
        }

        $submissions = $assignment->submissions()
            ->with('mahasiswa')
            ->latest()
            ->paginate(10);
        
        // with('mahasiswa') = eager loading data mahasiswa
        return view('dosen.submissions.index', compact('assignment', 'submissions'));
    }

    /**
     * Form untuk memberi nilai
     */
    public function edit(Submission $submission)
    {
        // Cek apakah submission ini milik tugas dosen yang login
        if ($submission->assignment->dosen_id !== auth()->id()) {
            abort(403);
        }

        return view('dosen.submissions.edit', compact('submission'));
    }

    /**
     * Simpan nilai dan feedback
     */
    public function update(Request $request, Submission $submission)
    {
        if ($submission->assignment->dosen_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
            // integer = harus angka bulat
            // min:0 = minimal 0
            // max:100 = maksimal 100
            
            'feedback' => 'nullable|string|max:1000',
        ]);

        // Update nilai dan status
        $validated['status'] = 'graded';
        
        $submission->update($validated);

        return redirect()
            ->route('dosen.submissions.index', $submission->assignment_id)
            ->with('success', 'Nilai berhasil disimpan!');
    }

    /**
     * Download file yang dikumpulkan mahasiswa
     */
    public function download(Submission $submission)
    {
        if ($submission->assignment->dosen_id !== auth()->id()) {
            abort(403);
        }

        // Cek apakah file ada
        if (!\Storage::disk('public')->exists($submission->file_pengumpulan)) {
            abort(404, 'File tidak ditemukan!');
        }

        // download() = paksa browser download file
        return \Storage::disk('public')->download($submission->file_pengumpulan);
    }
}