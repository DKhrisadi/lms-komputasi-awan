<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    protected $fillable = [
        'assignment_id',
        'user_id',
        'isi',
        'parent_id',
    ];

    /**
     * Relasi ke user yang berkomentar
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke tugas
     */
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * Relasi ke komentar induk (untuk reply)
     */
    public function parent()
    {
        return $this->belongsTo(Komentar::class, 'parent_id');
    }

    /**
     * Relasi ke balasan komentar
     */
    public function replies()
    {
        return $this->hasMany(Komentar::class, 'parent_id')->latest();
    }

    /**
     * Cek apakah komentar ini adalah reply
     */
    public function isReply()
    {
        return !is_null($this->parent_id);
    }
}