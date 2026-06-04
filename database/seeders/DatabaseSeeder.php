<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'nama' => 'Petugas',
            'username' => 'petugas',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas'
        ]);

        User::create([
            'nama' => 'Peminjam',
            'username' => 'peminjam',
            'password' => Hash::make('peminjam123'),
            'role' => 'peminjam'
        ]);
    }
}