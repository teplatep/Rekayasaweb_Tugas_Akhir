<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Create categories
        $kategori1 = Kategori::create([
            'nama_kategori' => 'Elektronik',
            'deskripsi' => 'Produk elektronik rumah tangga'
        ]);

        $kategori2 = Kategori::create([
            'nama_kategori' => 'Pakaian',
            'deskripsi' => 'Pakaian pria dan wanita'
        ]);

        // Create products
        Produk::create([
            'kategori_id' => $kategori1->id,
            'nama_produk' => 'Smartphone',
            'deskripsi' => 'Smartphone terbaru',
            'harga' => 2500000,
            'stok' => 50
        ]);

        Produk::create([
            'kategori_id' => $kategori2->id,
            'nama_produk' => 'Kemeja Casual',
            'deskripsi' => 'Kemeja pria casual',
            'harga' => 150000,
            'stok' => 100
        ]);

        // Create customers
        Pelanggan::create([
            'nama_pelanggan' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Sudirman No. 123, Jakarta'
        ]);

        Pelanggan::create([
            'nama_pelanggan' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'telepon' => '082345678901',
            'alamat' => 'Jl. Thamrin No. 45, Bandung'
        ]);
    }
}
