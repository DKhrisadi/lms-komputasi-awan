<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    /**
     * Simpan komentar baru
     */
    public function store(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'isi' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:komentars,id',
        ]);

        $validated['assignment_id'] = $assignment->id;
        $validated['user_id'] = auth()->id();

        Komentar::create($validated);

        // Redirect sesuai role
        if (auth()->user()->isDosen()) {
            return redirect()
                ->route('dosen.assignments.show', $assignment)
                ->with('success', 'Komentar berhasil ditambahkan!');
        } else {
            return redirect()
                ->route('mahasiswa.assignments.show', $assignment)
                ->with('success', 'Pertanyaan berhasil dikirim!');
        }
    }

    /**
     * Hapus komentar
     */
    public function destroy(Komentar $komentar)
    {
        // Hanya pemilik komentar atau admin yang bisa hapus
        if ($komentar->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $assignment = $komentar->assignment;
        $komentar->delete();

        return back()->with('success', 'Komentar berhasil dihapus!');
    }
}