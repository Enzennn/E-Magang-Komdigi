<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@komdigi.go.id',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '021-1234-5678',
            'address' => 'Jakarta, Indonesia',
            'place_of_birth' => 'Jakarta',
            'date_of_birth' => '1990-01-01',
            'identity_number' => '1234567890123456',
        ]);

        // Create test pelamar user
        User::create([
            'name' => 'Test Pelamar',
            'email' => 'pelamar@test.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => 'pelamar',
            'phone' => '081234567890',
            'address' => 'Surabaya, Indonesia',
            'place_of_birth' => 'Surabaya',
            'date_of_birth' => '2000-05-15',
            'identity_number' => '1234567890123457',
            'nim_nip' => '2023001001',
            'program_studi' => 'Sistem Informasi',
        ]);
    }
}