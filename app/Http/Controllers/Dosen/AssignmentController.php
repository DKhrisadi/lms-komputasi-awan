<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Kelas;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * Tampilkan daftar tugas yang dibuat dosen ini
     */
    public function index()
    {
        $assignments = Assignment::where('dosen_id', auth()->id())
            ->with('kelas') // Load kelas
            ->latest()
            ->paginate(10);
        
        return view('dosen.assignments.index', compact('assignments'));
    }

    /**
     * Form buat tugas baru
     */
    public function create()
    {
        $kelas = Kelas::where('dosen_id', auth()->id())
            ->orderBy('nama')
            ->get();
        
        return view('dosen.assignments.create', compact('kelas'));
    }

    /**
     * Simpan tugas baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'nullable|exists:kelas,id',
            'file_tugas' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
            'deadline' => 'required|date|after:now',
        ]);

        // Jika dosen upload file
        if ($request->hasFile('file_tugas')) {
            $validated['file_tugas'] = $request->file('file_tugas')->store('tugas', 'public');
        }

        // Set dosen_id sebagai user yang sedang login
        $validated['dosen_id'] = auth()->id();

        Assignment::create($validated);

        return redirect()
            ->route('dosen.assignments.index')
            ->with('success', 'Tugas berhasil dibuat!');
    }

    /**
     * Detail tugas
     */
    public function show(Assignment $assignment)
    {
        if ($assignment->dosen_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak melihat tugas ini!');
        }

        $assignment->load(['submissions.mahasiswa', 'kelas']);
        
        // Ambil semua mahasiswa
        $allStudents = \App\Models\User::where('role', 'mahasiswa')->get();
        
        // Cari mahasiswa yang SUDAH mengumpulkan
        $submittedStudentIds = $assignment->submissions->pluck('mahasiswa_id')->toArray();
        
        // Cari mahasiswa yang BELUM mengumpulkan
        $notSubmittedStudents = $allStudents->filter(function($student) use ($submittedStudentIds) {
            return !in_array($student->id, $submittedStudentIds);
        });
        
        return view('dosen.assignments.show', compact(
            'assignment', 
            'notSubmittedStudents'
        ));
    }

    /**
     * Form edit tugas
     */
    public function edit(Assignment $assignment)
    {
        if ($assignment->dosen_id !== auth()->id()) {
            abort(403);
        }

        $kelas = Kelas::where('dosen_id', auth()->id())
            ->orderBy('nama')
            ->get();

        return view('dosen.assignments.edit', compact('assignment', 'kelas'));
    }


    /**
     * Update tugas
     */
    public function update(Request $request, Assignment $assignment)
    {
        if ($assignment->dosen_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'nullable|exists:kelas,id',
            'file_tugas' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
            'deadline' => 'required|date',
        ]);

        // Kalau ada file baru, hapus file lama lalu upload baru
        if ($request->hasFile('file_tugas')) {
            if ($assignment->file_tugas) {
                \Storage::disk('public')->delete($assignment->file_tugas);
            }
            $validated['file_tugas'] = $request->file('file_tugas')->store('tugas', 'public');
        }

        $assignment->update($validated);

        return redirect()
            ->route('dosen.assignments.index')
            ->with('success', 'Tugas berhasil diupdate!');
    }

    /**
     * Hapus tugas
     */
    public function destroy(Assignment $assignment)
    {
        if ($assignment->dosen_id !== auth()->id()) {
            abort(403);
        }

        if ($assignment->file_tugas) {
            \Storage::disk('public')->delete($assignment->file_tugas);
        }

        $assignment->delete();

        return redirect()
            ->route('dosen.assignments.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }

    /**
     * Toggle status tugas (Active ↔ Closed)
     */
    public function toggleStatus(Assignment $assignment)
    {
        if ($assignment->dosen_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengubah tugas ini!');
        }

        $assignment->status = $assignment->status === 'active' ? 'closed' : 'active';
        $assignment->save();

        $message = $assignment->status === 'active' 
            ? 'Tugas berhasil dibuka kembali!' 
            : 'Tugas berhasil ditutup!';

        return redirect()
            ->back()
            ->with('success', $message);
    }
}