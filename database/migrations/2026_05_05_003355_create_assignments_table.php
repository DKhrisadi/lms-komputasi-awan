<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            
            // Judul tugas
            $table->string('judul');
            
            // Deskripsi/detail tugas
            $table->text('deskripsi')->nullable();
            // nullable() = boleh kosong (NULL)
            // Kalau tidak pakai nullable, wajib diisi
            
            // File tugas (opsional, dosen bisa lampirkan PDF/PPT dsb)
            $table->string('file_tugas')->nullable();
            // Nanti kita simpan path file-nya, bukan file aslinya
            // Contoh: 'tugas/matematika_bab1.pdf'
            
            // Deadline pengumpulan
            $table->dateTime('deadline');
            // dateTime = bisa simpan tanggal DAN jam
            // Contoh: 2024-12-31 23:59:00
            
            // Foreign key ke dosen (yang membuat tugas)
            $table->foreignId('dosen_id')->constrained('users')->onDelete('cascade');
            // constrained('users') = spesifik merujuk ke tabel users
            // Karena nama kolom 'dosen_id' bukan 'user_id'
            // Laravel tidak bisa auto-detect, jadi harus ditulis manual
            
            // Status tugas
            $table->enum('status', ['active', 'closed'])->default('active');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};