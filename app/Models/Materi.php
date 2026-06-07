<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'file_materi',
        'dosen_id',
        'kelas_id', // GANTI INI
        'status',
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
}