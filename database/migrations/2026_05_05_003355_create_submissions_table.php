<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            
            // Foreign key ke tabel assignments (tugas mana yang dikumpulkan)
            $table->foreignId('assignment_id')->constrained()->onDelete('cascade');
            
            // Foreign key ke tabel users (mahasiswa yang mengumpulkan)
            $table->foreignId('mahasiswa_id')->constrained('users')->onDelete('cascade');
            
            // File yang dikumpulkan mahasiswa
            $table->string('file_pengumpulan');
            // Ini WAJIB diisi karena mahasiswa harus upload file
            
            // Catatan dari mahasiswa (opsional)
            $table->text('catatan')->nullable();
            
            // Nilai dari dosen (opsional, belum tentu langsung dinilai)
            $table->integer('nilai')->nullable();
            // integer = tipe data angka bulat
            // Misal: 85, 90, 100
            
            // Komentar/feedback dari dosen
            $table->text('feedback')->nullable();
            
            // Status pengumpulan
            $table->enum('status', ['submitted', 'late', 'graded'])->default('submitted');
            // submitted = tepat waktu
            // late = terlambat
            // graded = sudah dinilai
            
            // Indikator apakah terlambat
            $table->boolean('is_late')->default(false);
            // boolean = true/false
            // false = tidak terlambat, true = terlambat
            
            $table->timestamps();
            
            // Unique constraint: 1 mahasiswa hanya bisa submit 1 kali per tugas
            // Tapi bisa direvisi (update submission yang sudah ada)
            $table->unique(['assignment_id', 'mahasiswa_id']);
            // unique() = mencegah duplikasi
            // Kombinasi assignment_id + mahasiswa_id harus UNIK
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};