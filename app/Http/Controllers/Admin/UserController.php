<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Tampilkan daftar semua user
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter berdasarkan pencarian nama/email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        
        // Statistik
        $totalAdmin = User::where('role', 'admin')->count();
        $totalDosen = User::where('role', 'dosen')->count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        return view('admin.users.index', compact(
            'users', 
            'totalAdmin', 
            'totalDosen', 
            'totalMahasiswa'
        ));
    }

    /**
     * Form tambah user baru
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Simpan user baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,dosen,mahasiswa',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User ' . $validated['name'] . ' berhasil dibuat!');
    }

    /**
     * Detail user
     */
    public function show(User $user)
    {
        // Load relasi sesuai role
        if ($user->isDosen()) {
            $user->load(['kelas', 'assignments']);
        } elseif ($user->isMahasiswa()) {
            $user->load('enrolledKelas');
        }

        return view('admin.users.show', compact('user'));
    }

    /**
     * Form edit user
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,dosen,mahasiswa',
        ]);

        // Hanya update password kalau diisi
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User ' . $user->name . ' berhasil diupdate!');
    }

    /**
     * Hapus user (soft delete atau hard delete)
     */
    public function destroy(User $user)
    {
        // Jangan hapus diri sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus diri sendiri!');
        }

        // Cek apakah dosen punya kelas/tugas
        if ($user->isDosen()) {
            $user->kelas()->delete(); // Hapus kelasnya
            $user->assignments()->delete(); // Hapus tugasnya
        }

        // Cek apakah mahasiswa punya submission
        if ($user->isMahasiswa()) {
            $user->submissions()->delete();
            $user->enrolledKelas()->detach(); // Keluar dari semua kelas
        }

        $userName = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User ' . $userName . ' berhasil dihapus!');
    }

    /**
     * Bulk delete users
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return back()->with('error', 'Tidak ada user yang dipilih!');
        }

        // Jangan hapus diri sendiri
        $ids = array_filter($ids, function($id) {
            return $id != auth()->id();
        });

        User::whereIn('id', $ids)->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', count($ids) . ' user berhasil dihapus!');
    }
}