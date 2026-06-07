<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Tambahkan role ke fillable
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ===== RELATIONSHIP =====
    
    // Relasi ke announcements (untuk admin)
    // hasMany = satu user bisa punya banyak announcement
    public function announcements()
    {
        return $this->hasMany(Announcement::class);
        // hasMany(Announcement::class) = cari di tabel announcements
        // kolom user_id yang mengacu ke id di tabel users
    }

    // Relasi ke assignments yang dibuat (untuk dosen)
    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'dosen_id');
        // Kenapa pakai 'dosen_id'?
        // Karena di tabel assignments, foreign key-nya 'dosen_id'
        // Bukan 'user_id', jadi harus disebutkan
    }

    // Relasi ke submissions (untuk mahasiswa)
    public function submissions()
    {
        return $this->hasMany(Submission::class, 'mahasiswa_id');
    }

    // ===== HELPER METHOD =====
    
    // Cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Cek apakah user adalah dosen
    public function isDosen()
    {
        return $this->role === 'dosen';
    }

    // Cek apakah user adalah mahasiswa
    public function isMahasiswa()
    {
        return $this->role === 'mahasiswa';
    }

    /**
 * Relasi ke kelas yang diikuti mahasiswa
 */
    public function enrolledKelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_mahasiswa', 'mahasiswa_id', 'kelas_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    /**
     * Relasi ke kelas yang diajar dosen
     */
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'dosen_id');
    }
}