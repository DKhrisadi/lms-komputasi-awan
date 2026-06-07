<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil 5 pengumuman terbaru
        $announcements = Announcement::latest()->take(5)->get();
        
        // Statistik (opsional, buat dashboard lebih hidup)
        $totalAnnouncements = Announcement::count();
        $totalUsers = User::count();
        $totalDosen = User::where('role', 'dosen')->count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $totalUsers = User::count();
        
        return view('admin.dashboard', compact(
            'announcements',
            'totalAnnouncements',
            'totalUsers',
            'totalDosen',
            'totalMahasiswa'
        ));
    }
}