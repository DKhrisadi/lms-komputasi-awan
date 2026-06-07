<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    /**
     * Form untuk mengumpulkan tugas
     */
    public function create(Assignment $assignment)
    {
        // Cek apakah tugas masih aktif
        if ($assignment->status !== 'active') {
            return back()->with('error', 'Tugas sudah ditutup!');
        }

        // Cek apakah sudah mengumpulkan
        $existingSubmission = Submission::where('assignment_id', $assignment->id)
            ->where('mahasiswa_id', auth()->id())
            ->first();

        if ($existingSubmission) {
            // Kalau sudah mengumpulkan, redirect ke edit
            return redirect()
                ->route('mahasiswa.submissions.edit', $existingSubmission);
        }

        return view('mahasiswa.submissions.create', compact('assignment'));
    }

    /**
     * Simpan pengumpulan tugas
     */
    public function store(Request $request, Assignment $assignment)
    {
        // Cek apakah sudah mengumpulkan
        $existing = Submission::where('assignment_id', $assignment->id)
            ->where('mahasiswa_id', auth()->id())
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah mengumpulkan tugas ini!');
        }

        // Validasi
        $validated = $request->validate([
            'file_pengumpulan' => 'required|file|mimes:pdf,doc,docx,zip,rar|max:10240',
            'catatan' => 'nullable|string|max:500',
        ]);

        // Upload file
        $validated['file_pengumpulan'] = $request->file('file_pengumpulan')
            ->store('submissions', 'public');
        
        $validated['assignment_id'] = $assignment->id;
        $validated['mahasiswa_id'] = auth()->id();
        
        // Cek apakah terlambat
        $validated['is_late'] = now()->greaterThan($assignment->deadline);
        $validated['status'] = $validated['is_late'] ? 'late' : 'submitted';

        Submission::create($validated);

        return redirect()
            ->route('mahasiswa.assignments.index')
            ->with('success', 'Tugas berhasil dikumpulkan!');
    }

    /**
     * Form edit pengumpulan (revisi)
     */
    public function edit(Submission $submission)
    {
        // Cek kepemilikan
        if ($submission->mahasiswa_id !== auth()->id()) {
            abort(403);
        }

        // Cek apakah sudah dinilai
        if ($submission->isGraded()) {
            return back()->with('error', 'Tugas sudah dinilai, tidak bisa direvisi!');
        }

        return view('mahasiswa.submissions.edit', compact('submission'));
    }

    /**
     * Update pengumpulan (revisi)
     */
    public function update(Request $request, Submission $submission)
    {
        if ($submission->mahasiswa_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'file_pengumpulan' => 'required|file|mimes:pdf,doc,docx,zip,rar|max:10240',
            'catatan' => 'nullable|string|max:500',
        ]);

        // Hapus file lama
        \Storage::disk('public')->delete($submission->file_pengumpulan);
        
        // Upload file baru
        $validated['file_pengumpulan'] = $request->file('file_pengumpulan')
            ->store('submissions', 'public');
        
        $validated['is_late'] = now()->greaterThan($submission->assignment->deadline);
        $validated['status'] = $validated['is_late'] ? 'late' : 'submitted';

        $submission->update($validated);

        return redirect()
            ->route('mahasiswa.assignments.index')
            ->with('success', 'Tugas berhasil direvisi!');
    }
    /**
 * Lihat detail pengumpulan (nilai & feedback)
 */
    public function show(Submission $submission)
    {
        // Cek kepemilikan - hanya mahasiswa pemilik yang bisa lihat
        if ($submission->mahasiswa_id !== auth()->id()) {
            abort(403);
        }

        // Load relasi assignment dan dosen
        $submission->load(['assignment.dosen']);
        // load() = eager loading untuk menghindari N+1 problem
        
        return view('mahasiswa.submissions.show', compact('submission'));
    }
}