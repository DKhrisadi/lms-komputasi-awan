<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Tampilkan daftar semua pengumuman
     * URL: /admin/announcements (GET)
     */
    public function index()
    {
        // Ambil semua pengumuman, urutkan dari yang terbaru
        // latest() = orderBy('created_at', 'desc')
        // paginate(10) = tampilkan 10 data per halaman
        $announcements = Announcement::latest()->paginate(10);
        
        // Compact = kirim variable ke view
        return view('admin.announcements.index', compact('announcements'));
    }

    /**
     * Tampilkan form untuk membuat pengumuman baru
     * URL: /admin/announcements/create (GET)
     */
    public function create()
    {
        // Hanya tampilkan form kosong
        return view('admin.announcements.create');
    }

    /**
     * Simpan pengumuman ke database
     * URL: /admin/announcements (POST)
     */
    public function store(Request $request)
    {
        // 1. VALIDASI INPUT
        // Selalu validasi input dari user untuk keamanan!
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            // required = wajib diisi
            // string = harus berupa teks
            // max:255 = maksimal 255 karakter
            
            'isi' => 'required|string',
            // Tidak pakai max karena tipe TEXT bisa banyak
            
            'status' => 'required|in:draft,published',
            // in:draft,published = nilainya harus salah satu dari ini
        ]);

        // 2. TAMBAHKAN USER_ID (siapa yang membuat)
        // auth()->id() = ambil ID user yang sedang login
        $validated['user_id'] = auth()->id();

        // 3. SIMPAN KE DATABASE
        // create() = insert data ke tabel
        Announcement::create($validated);

        // 4. REDIRECT DENGAN PESAN SUKSES
        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dibuat!');
        
        // with() = kirim session flash (pesan sekali tampil)
    }

    /**
     * Tampilkan detail pengumuman
     * URL: /admin/announcements/{announcement} (GET)
     */
    public function show(Announcement $announcement)
    {
        // Route Model Binding: Laravel otomatis cari data berdasarkan ID
        // $announcement langsung berisi data dari database
        return view('admin.announcements.show', compact('announcement'));
    }

    /**
     * Tampilkan form edit pengumuman
     * URL: /admin/announcements/{announcement}/edit (GET)
     */
    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    /**
     * Update pengumuman di database
     * URL: /admin/announcements/{announcement} (PUT/PATCH)
     */
    public function update(Request $request, Announcement $announcement)
    {
        // Validasi sama seperti store
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        // update() = memperbarui data yang sudah ada
        $announcement->update($validated);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diupdate!');
    }

    /**
     * Hapus pengumuman dari database
     * URL: /admin/announcements/{announcement} (DELETE)
     */
    public function destroy(Announcement $announcement)
    {
        // Hapus data
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus!');
    }
}