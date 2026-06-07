<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');                          // Judul materi
            $table->text('deskripsi')->nullable();            // Deskripsi materi
            $table->string('file_materi')->nullable();        // File materi (PDF, PPT, dll)
            $table->foreignId('dosen_id')->constrained('users')->onDelete('cascade'); // Dosen pembuat
            $table->foreignId('kategori_id')->nullable()->constrained()->onDelete('set null'); // Kategori
            $table->enum('status', ['draft', 'published'])->default('published'); // Status
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};