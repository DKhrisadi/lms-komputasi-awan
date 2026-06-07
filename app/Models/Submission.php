<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'assignment_id',
        'mahasiswa_id',
        'file_pengumpulan',
        'catatan',
        'nilai',
        'feedback',
        'status',
        'is_late',
    ];

    // ===== RELATIONSHIP =====
    
    // Relasi ke assignment (tugas yang dikumpulkan)
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
        // Cara pakai: $submission->assignment->judul
    }

    // Relasi ke mahasiswa (yang mengumpulkan)
    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
        // Cara pakai: $submission->mahasiswa->name
    }

    // ===== HELPER METHOD =====
    
    // Cek apakah submission sudah dinilai
    public function isGraded()
    {
        return $this->status === 'graded';
    }

    // Cek apakah terlambat
    public function isLate()
    {
        return $this->is_late;
    }
}