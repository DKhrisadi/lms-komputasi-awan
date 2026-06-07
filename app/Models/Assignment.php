<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'file_tugas',
        'deadline',
        'dosen_id',
        'status',
        'kelas_id', // GANTI INI
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    /**
     * Relasi ke dosen pembuat
     */
    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    /**
     * Relasi ke kategori
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Relasi ke submissions
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Relasi ke komentar
     */
    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }

    /**
     * Cek deadline sudah lewat
     */
    public function isDeadlinePassed()
    {
        return now()->greaterThan($this->deadline);
    }

    /**
     * Hitung total pengumpulan
     */
    public function totalSubmissions()
    {
        return $this->submissions()->count();
    }
}