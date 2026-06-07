<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Tampilkan daftar kategori milik dosen ini
     */
    public function index()
    {
        $kategoris = Kategori::where('dosen_id', auth()->id())
            ->withCount('assignments') // Hitung jumlah tugas
            ->latest()
            ->paginate(10);
        
        return view('dosen.kategoris.index', compact('kategoris'));
    }

    /**
     * Form buat kategori baru
     */
    public function create()
    {
        return view('dosen.kategoris.create');
    }

    /**
     * Simpan kategori baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama,NULL,id,dosen_id,' . auth()->id(),
            // unique dengan where clause: nama harus unik per dosen
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'nama.unique' => 'Anda sudah punya kategori dengan nama ini!',
        ]);

        $validated['dosen_id'] = auth()->id();

        Kategori::create($validated);

        return redirect()
            ->route('dosen.kategoris.index')
            ->with('success', 'Kategori berhasil dibuat!');
    }

    /**
     * Detail kategori dan tugas di dalamnya
     */
    public function show(Kategori $kategori)
    {
        // Cek kepemilikan
        if ($kategori->dosen_id !== auth()->id()) {
            abort(403);
        }

        $assignments = $kategori->assignments()->latest()->paginate(10);
        
        return view('dosen.kategoris.show', compact('kategori', 'assignments'));
    }

    /**
     * Form edit kategori
     */
    public function edit(Kategori $kategori)
    {
        if ($kategori->dosen_id !== auth()->id()) {
            abort(403);
        }

        return view('dosen.kategoris.edit', compact('kategori'));
    }

    /**
     * Update kategori
     */
    public function update(Request $request, Kategori $kategori)
    {
        if ($kategori->dosen_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama,' . $kategori->id . ',id,dosen_id,' . auth()->id(),
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('dosen.kategoris.index')
            ->with('success', 'Kategori berhasil diupdate!');
    }

    /**
     * Hapus kategori
     */
    public function destroy(Kategori $kategori)
    {
        if ($kategori->dosen_id !== auth()->id()) {
            abort(403);
        }

        // Cek apakah ada tugas dalam kategori
        if ($kategori->assignments()->count() > 0) {
            return back()->with('error', 'Kategori masih memiliki tugas! Pindahkan atau hapus tugas terlebih dahulu.');
        }

        $kategori->delete();

        return redirect()
            ->route('dosen.kategoris.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}