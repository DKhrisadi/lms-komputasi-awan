<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Nama kategori: Matematika, Fisika, dll
            $table->text('deskripsi')->nullable(); // Deskripsi kategori
            $table->foreignId('dosen_id')->constrained('users')->onDelete('cascade'); // Dosen pembuat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};