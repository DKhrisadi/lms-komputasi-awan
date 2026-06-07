<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Method up() = JALANKAN perubahan ke database
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // enum = tipe data yang nilainya terbatas/pilihan tertentu
            // ['admin', 'dosen', 'mahasiswa'] = hanya 3 pilihan ini yang valid
            // default('mahasiswa') = kalau tidak diisi, otomatis jadi mahasiswa
            $table->enum('role', ['admin', 'dosen', 'mahasiswa'])->default('mahasiswa')->after('password');
            
            // Penjelasan tambahan:
            // - after('password'): meletakkan kolom role setelah kolom password
            // - enum bagus untuk data yang pilihannya sudah pasti
            //   seperti jenis kelamin, status, role, dll
        });
    }

    /**
     * Reverse the migrations.
     * Method down() = BATALKAN perubahan (rollback)
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // dropColumn = hapus kolom
            $table->dropColumn('role');
        });
    }
};