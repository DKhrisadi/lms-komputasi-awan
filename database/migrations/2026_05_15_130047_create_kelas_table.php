<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                              // Nama kelas: Matematika Dasar, dll
            $table->string('kode')->unique();                    // Kode unik: MATH101, PHYS101
            $table->text('deskripsi')->nullable();               // Deskripsi kelas
            $table->foreignId('dosen_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};