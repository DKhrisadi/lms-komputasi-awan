<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    // fillable = kolom mana yang boleh diisi massal
    // Ini melindungi dari Mass Assignment Vulnerability
    // Contoh: Announcement::create($request->all())
    protected $fillable = [
        'judul',
        'isi',
        'user_id',
        'status',
    ];

    // ===== RELATIONSHIP =====
    
    // Relasi ke user (admin yang membuat)
    // belongsTo = kebalikan dari hasMany
    // Satu announcement dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Cara pakai nanti:
    // $announcement->user->name => "Admin Utama"
}