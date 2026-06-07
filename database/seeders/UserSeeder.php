<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@lms.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Dosen
        User::create([
            'name' => 'Budi Dosen',
            'email' => 'dosen@lms.com',
            'password' => bcrypt('dosen123'),
            'role' => 'dosen',
        ]);

        // Mahasiswa
        User::create([
            'name' => 'Andi Mahasiswa',
            'email' => 'mahasiswa@lms.com',
            'password' => bcrypt('mahasiswa123'),
            'role' => 'mahasiswa',
        ]);

        echo "User dummy berhasil dibuat!\n";
        echo "Admin: admin@lms.com / admin123\n";
        echo "Dosen: dosen@lms.com / dosen123\n";
        echo "Mahasiswa: mahasiswa@lms.com / mahasiswa123\n";
    }
}