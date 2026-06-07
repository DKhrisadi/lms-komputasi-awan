<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KelasController extends Controller
{
    /**
     * Daftar kelas yang diajar dosen ini
     */
    public function index()
    {
        $kelas = Kelas::where('dosen_id', auth()->id())
            ->withCount('mahasiswas')
            ->latest()
            ->paginate(10);
        
        return view('dosen.kelas.index', compact('kelas'));
    }

    /**
     * Form buat kelas baru
     */
    public function create()
    {
        return view('dosen.kelas.create');
    }

    /**
     * Simpan kelas baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:20|unique:kelas,kode',
            'deskripsi' => 'nullable|string',
        ], [
            'kode.unique' => 'Kode kelas sudah digunakan!',
        ]);

        // Auto-generate kode kalau kosong
        if (empty($validated['kode'])) {
            $validated['kode'] = strtoupper(Str::random(6));
        }

        $validated['dosen_id'] = auth()->id();
        $validated['status'] = 'active';

        Kelas::create($validated);

        return redirect()
            ->route('dosen.kelas.index')
            ->with('success', 'Kelas berhasil dibuat! Kode: ' . $validated['kode']);
    }

    /**
     * Detail kelas + mahasiswa yang enroll
     */
    public function show(Kelas $kela)
    {
        if ($kela->dosen_id !== auth()->id()) {
            abort(403);
        }

        $kela->load(['mahasiswas', 'assignments', 'materis']);
        
        return view('dosen.kelas.show', compact('kela'));
    }

    /**
     * Form edit kelas
     */
    public function edit(Kelas $kela)
    {
        if ($kela->dosen_id !== auth()->id()) {
            abort(403);
        }

        return view('dosen.kelas.edit', compact('kela'));
    }

    /**
     * Update kelas
     */
    public function update(Request $request, Kelas $kela)
    {
        if ($kela->dosen_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|max:20|unique:kelas,kode,' . $kela->id,
            'deskripsi' => 'nullable|string',
        ]);

        $kela->update($validated);

        return redirect()
            ->route('dosen.kelas.index')
            ->with('success', 'Kelas berhasil diupdate!');
    }

    /**
     * Hapus kelas
     */
    public function destroy(Kelas $kela)
    {
        if ($kela->dosen_id !== auth()->id()) {
            abort(403);
        }

        $kela->delete();

        return redirect()
            ->route('dosen.kelas.index')
            ->with('success', 'Kelas berhasil dihapus!');
    }
}