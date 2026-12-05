<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kendaraan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Admin Rental',
            'email' => 'admin@rental.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'no_telp' => '081234567890',
            'alamat' => 'Kantor Pusat Tangerang Selatan',
        ]);

        // Akun Pelanggan
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('budi123'),
            'role' => 'pelanggan',
            'no_telp' => '085678901234',
            'alamat' => 'Jl. Raya Serpong No. 10',
        ]);

        // Data Kendaraan Contoh
        Kendaraan::create([
            'kode_kendaraan' => 'KND-001',
            'nama_kendaraan' => 'Avanza 1.3 G',
            'merk' => 'Toyota',
            'plat_nomor' => 'B 1234 ABC',
            'harga_sewa' => 350000,
            'status' => 'tersedia',
        ]);

        Kendaraan::create([
            'kode_kendaraan' => 'KND-002',
            'nama_kendaraan' => 'Brio Satya E',
            'merk' => 'Honda',
            'plat_nomor' => 'B 5678 DEF',
            'harga_sewa' => 250000,
            'status' => 'tersedia',
        ]);

        Kendaraan::create([
            'kode_kendaraan' => 'KND-003',
            'nama_kendaraan' => 'Vario 150',
            'merk' => 'Honda',
            'plat_nomor' => 'B 9012 GHI',
            'harga_sewa' => 100000,
            'status' => 'tersedia',
        ]);
    }
}