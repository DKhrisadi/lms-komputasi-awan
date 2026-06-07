<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Kelas;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    /**
     * Tampilkan daftar materi milik dosen ini
     */
    public function index()
    {
        $materis = Materi::where('dosen_id', auth()->id())
            ->with('kelas')
            ->latest()
            ->paginate(10);
        
        return view('dosen.materis.index', compact('materis'));
    }

    /**
     * Form buat materi baru
     */
    public function create()
    {
        // Ambil kelas milik dosen ini (GANTI DARI Kategori KE Kelas)
        $kelas = Kelas::where('dosen_id', auth()->id())
            ->orderBy('nama')
            ->get();
        
        return view('dosen.materis.create', compact('kelas'));
    }

    /**
     * Simpan materi baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'nullable|exists:kelas,id',  // GANTI kategori_id KE kelas_id
            'file_materi' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:20480',
            'status' => 'required|in:draft,published',
        ]);

        // Upload file jika ada
        if ($request->hasFile('file_materi')) {
            $validated['file_materi'] = $request->file('file_materi')->store('materi', 'public');
        }

        $validated['dosen_id'] = auth()->id();

        Materi::create($validated);

        return redirect()
            ->route('dosen.materis.index')
            ->with('success', 'Materi berhasil dibuat!');
    }

    /**
     * Detail materi
     */
    public function show(Materi $materi)
    {
        // Cek kepemilikan
        if ($materi->dosen_id !== auth()->id()) {
            abort(403);
        }

        $materi->load('kelas'); // Load relasi kelas

        return view('dosen.materis.show', compact('materi'));
    }

    /**
     * Form edit materi
     */
    public function edit(Materi $materi)
    {
        if ($materi->dosen_id !== auth()->id()) {
            abort(403);
        }

        // Ambil kelas milik dosen ini (GANTI DARI Kategori KE Kelas)
        $kelas = Kelas::where('dosen_id', auth()->id())
            ->orderBy('nama')
            ->get();

        return view('dosen.materis.edit', compact('materi', 'kelas'));
    }

    /**
     * Update materi
     */
    public function update(Request $request, Materi $materi)
    {
        if ($materi->dosen_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'nullable|exists:kelas,id',  // GANTI kategori_id KE kelas_id
            'file_materi' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:20480',
            'status' => 'required|in:draft,published',
        ]);

        // Upload file baru jika ada
        if ($request->hasFile('file_materi')) {
            // Hapus file lama
            if ($materi->file_materi) {
                \Storage::disk('public')->delete($materi->file_materi);
            }
            $validated['file_materi'] = $request->file('file_materi')->store('materi', 'public');
        }

        $materi->update($validated);

        return redirect()
            ->route('dosen.materis.index')
            ->with('success', 'Materi berhasil diupdate!');
    }

    /**
     * Hapus materi
     */
    public function destroy(Materi $materi)
    {
        if ($materi->dosen_id !== auth()->id()) {
            abort(403);
        }

        // Hapus file jika ada
        if ($materi->file_materi) {
            \Storage::disk('public')->delete($materi->file_materi);
        }

        $materi->delete();

        return redirect()
            ->route('dosen.materis.index')
            ->with('success', 'Materi berhasil dihapus!');
    }

    /**
     * Download file materi
     */
    public function download(Materi $materi)
    {
        // Cek apakah materi milik dosen ini atau materi sudah published
        if ($materi->dosen_id !== auth()->id() && $materi->status !== 'published') {
            abort(403);
        }

        if (!$materi->file_materi) {
            return back()->with('error', 'Tidak ada file!');
        }

        return \Storage::disk('public')->download($materi->file_materi);
    }
}