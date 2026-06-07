<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Assignment;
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
        
        // Statistik mahasiswa ini
        $totalAssignments = Assignment::where('status', 'active')->count();
        $totalSubmissions = Submission::where('mahasiswa_id', auth()->id())->count();
        $pendingAssignments = Assignment::where('status', 'active')
            ->whereDoesntHave('submissions', function($query) {
                $query->where('mahasiswa_id', auth()->id());
            })->count();
        
        return view('mahasiswa.dashboard', compact(
            'announcements',
            'totalAssignments',
            'totalSubmissions',
            'pendingAssignments'
        ));
    }
}