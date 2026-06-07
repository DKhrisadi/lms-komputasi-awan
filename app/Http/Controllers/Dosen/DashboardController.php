<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Kelas;
use App\Models\Materi;
use App\Models\Submission;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil 5 pengumuman terbaru yang published
        $announcements = Announcement::where('status', 'published')
            ->latest()
            ->take(5)
            ->get();
        
        // Statistik tugas dosen ini
        $totalAssignments = Assignment::where('dosen_id', auth()->id())->count();
        
        // Statistik pengumpulan
        $totalSubmissions = Submission::whereHas('assignment', function($query) {
            $query->where('dosen_id', auth()->id());
        })->count();
        
        // Kelas yang diajar dosen ini (GANTI DARI KATEGORI KE KELAS)
        $kelas = Kelas::where('dosen_id', auth()->id())
            ->withCount('assignments')  // Hitung tugas per kelas
            ->latest()
            ->take(5)
            ->get();
        
        // Total kelas
        $totalKelas = Kelas::where('dosen_id', auth()->id())->count();
        
        // Total materi
        $totalMateris = Materi::where('dosen_id', auth()->id())->count();
        
        // Tugas tanpa kelas
        $uncategorizedAssignments = Assignment::where('dosen_id', auth()->id())
            ->whereNull('kelas_id')
            ->count();

        return view('dosen.dashboard', compact(
            'announcements',
            'totalAssignments',
            'totalSubmissions',
            'kelas',           // GANTI DARI $kategoris
            'totalKelas',      // GANTI DARI $totalKategoris
            'totalMateris',
            'uncategorizedAssignments'
        ));
    }
}