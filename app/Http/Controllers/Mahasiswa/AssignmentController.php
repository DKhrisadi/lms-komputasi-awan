<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * Lihat daftar tugas yang tersedia
     */
    public function index()
    {
        // Ambil ID kelas yang di-enroll mahasiswa
        $enrolledKelasIds = auth()->user()->enrolledKelas()->pluck('kelas_id')->toArray();
        
        // Tampilkan tugas dari kelas yang di-enroll saja
        $assignments = Assignment::whereIn('kelas_id', $enrolledKelasIds)
            ->where('status', 'active')
            ->with(['dosen', 'kelas', 'submissions' => function($query) {
                $query->where('mahasiswa_id', auth()->id());
            }])
            ->latest()
            ->paginate(10);
        
        return view('mahasiswa.assignments.index', compact('assignments'));
    }

    /**
     * Detail tugas
     */
    public function show(Assignment $assignment)
    {
        // Cek apakah mahasiswa sudah mengumpulkan
        $existingSubmission = Submission::where('assignment_id', $assignment->id)
            ->where('mahasiswa_id', auth()->id())
            ->first();
        
        // first() = ambil data pertama yang cocok
        
        return view('mahasiswa.assignments.show', compact('assignment', 'existingSubmission'));
    }

    /**
     * Download file tugas dari dosen
     */
    public function download(Assignment $assignment)
    {
        if (!$assignment->file_tugas) {
            return back()->with('error', 'Tidak ada file tugas!');
        }

        return \Storage::disk('public')->download($assignment->file_tugas);
    }
}