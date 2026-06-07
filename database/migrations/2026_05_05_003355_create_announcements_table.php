<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            // id() = primary key, auto increment
            // BIGINT UNSIGNED, auto_increment, primary key
            $table->id();
            
            // Judul pengumuman
            // string('judul', 255) = VARCHAR(255)
            $table->string('judul');
            
            // Isi pengumuman
            // text() = tipe data TEXT (bisa menampung banyak karakter)
            // beda dengan string() yang terbatas, text() bisa ribuan karakter
            $table->text('isi');
            
            // Foreign key ke tabel users (siapa yang membuat)
            // foreignId() = BIGINT UNSIGNED, cocok untuk relasi
            // constrained() = otomatis bikin foreign key ke tabel users
            // onDelete('cascade') = kalau user dihapus, pengumumannya juga ikut terhapus
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Status pengumuman: draft/published
            // Gunakan enum lagi untuk pilihan terbatas
            $table->enum('status', ['draft', 'published'])->default('published');
            
            // Timestamps: otomatis buat kolom created_at dan updated_at
            $table->timestamps();
            
            // Penjelasan:
            // - created_at: terisi otomatis saat data dibuat
            // - updated_at: terisi & update otomatis saat data diubah
            // - Laravel auto-maintain kedua kolom ini
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};