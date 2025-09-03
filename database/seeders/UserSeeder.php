<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Skip creating admin user because it's already created in AdminSeeder

        // Create Sample Pelamar Users
        User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad.fauzi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelamar',
            'phone' => '081234567890',
            'address' => 'Jl. Sudirman No. 123, Jakarta Selatan',
            'date_of_birth' => '2000-05-15',
            'nim_nip' => '1234567890',
            'program_studi' => 'Sistem Informasi',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti.nurhaliza@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelamar',
            'phone' => '081987654321',
            'address' => 'Jl. Thamrin No. 456, Jakarta Pusat',
            'date_of_birth' => '1999-12-20',
            'nim_nip' => '0987654321',
            'program_studi' => 'Teknik Informatika',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelamar',
            'phone' => '081122334455',
            'address' => 'Jl. Gatot Subroto No. 789, Jakarta Selatan',
            'date_of_birth' => '2001-03-10',
            'nim_nip' => '1122334455',
            'program_studi' => 'Ilmu Komputer',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Maya Sari',
            'email' => 'maya.sari@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelamar',
            'phone' => '081555666777',
            'address' => 'Jl. Kuningan No. 321, Jakarta Selatan',
            'date_of_birth' => '2000-08-25',
            'nim_nip' => '5566677788',
            'program_studi' => 'Desain Komunikasi Visual',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Rizki Pratama',
            'email' => 'rizki.pratama@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelamar',
            'phone' => '081888999000',
            'address' => 'Jl. Rasuna Said No. 654, Jakarta Selatan',
            'date_of_birth' => '1998-11-30',
            'nim_nip' => '8899900011',
            'program_studi' => 'Teknologi Informasi',
            'email_verified_at' => now(),
        ]);
    }
}