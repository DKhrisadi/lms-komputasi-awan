<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    // Nama tabel (default 'kelas')
    protected $table = 'kelas';

    protected $fillable = [
        'nama',
        'kode',
        'deskripsi',
        'dosen_id',
        'status',
    ];

    /**
     * Relasi ke dosen pengajar
     */
    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    /**
     * Relasi ke assignments dalam kelas ini
     */
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    /**
     * Relasi ke materis dalam kelas ini
     */
    public function materis()
    {
        return $this->hasMany(Materi::class);
    }

    /**
     * Relasi many-to-many ke mahasiswa yang enroll
     */
    public function mahasiswas()
    {
        return $this->belongsToMany(User::class, 'kelas_mahasiswa', 'kelas_id', 'mahasiswa_id')
            ->withPivot('status')
            ->withTimestamps();
    }

    /**
     * Hitung jumlah mahasiswa yang enroll
     */
    public function totalMahasiswa()
    {
        return $this->mahasiswas()->count();
    }

    /**
     * Cek apakah mahasiswa tertentu sudah enroll
     */
    public function isEnrolled($mahasiswaId)
    {
        return $this->mahasiswas()->where('mahasiswa_id', $mahasiswaId)->exists();
    }
}