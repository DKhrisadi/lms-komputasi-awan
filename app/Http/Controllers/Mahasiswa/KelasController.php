<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Browse semua kelas yang active (bisa di-enroll)
     */
    public function index()
    {
        // Ambil ID kelas yang sudah di-enroll mahasiswa ini
        $enrolledIds = auth()->user()->enrolledKelas()->pluck('kelas_id')->toArray();
        
        // Kelas yang sudah di-enroll
        $myKelas = Kelas::whereIn('id', $enrolledIds)
            ->with('dosen')
            ->withCount('mahasiswas')
            ->latest()
            ->get();
        
        // Kelas yang tersedia (belum di-enroll)
        $availableKelas = Kelas::where('status', 'active')
            ->whereNotIn('id', $enrolledIds)
            ->where('dosen_id', '!=', auth()->id()) // Bukan kelas sendiri
            ->with('dosen')
            ->withCount('mahasiswas')
            ->latest()
            ->get();
        
        return view('mahasiswa.kelas.index', compact('myKelas', 'availableKelas'));
    }

    /**
     * Detail kelas (hanya bisa lihat kalau sudah enroll)
     */
    public function show(Kelas $kela)
    {
        // Cek apakah mahasiswa sudah enroll
        if (!$kela->isEnrolled(auth()->id()) && $kela->dosen_id !== auth()->id()) {
            return redirect()
                ->route('mahasiswa.kelas.index')
                ->with('error', 'Anda harus enroll dulu!');
        }

        $kela->load(['dosen', 'assignments' => function($query) {
            $query->where('status', 'active')->latest()->take(5);
        }, 'materis' => function($query) {
            $query->where('status', 'published')->latest()->take(5);
        }]);
        
        return view('mahasiswa.kelas.show', compact('kela'));
    }

    /**
     * Enroll ke kelas
     */
    public function enroll(Request $request, Kelas $kela)
    {
        // Cek apakah sudah enroll
        if ($kela->isEnrolled(auth()->id())) {
            return back()->with('error', 'Anda sudah enroll di kelas ini!');
        }

        // Cek apakah kelas active
        if ($kela->status !== 'active') {
            return back()->with('error', 'Kelas tidak tersedia!');
        }

        // Enroll mahasiswa
        $kela->mahasiswas()->attach(auth()->id(), [
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('mahasiswa.kelas.show', $kela)
            ->with('success', 'Berhasil enroll ke kelas ' . $kela->nama . '!');
    }

    /**
     * Unenroll dari kelas
     */
    public function unenroll(Request $request, Kelas $kela)
    {
        if (!$kela->isEnrolled(auth()->id())) {
            return back()->with('error', 'Anda tidak terdaftar di kelas ini!');
        }

        $kela->mahasiswas()->detach(auth()->id());

        return redirect()
            ->route('mahasiswa.kelas.index')
            ->with('success', 'Berhasil keluar dari kelas!');
    }
}