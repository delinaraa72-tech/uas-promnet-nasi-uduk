<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Default
        User::create([
            'name' => 'Admin Nasi Uduk',
            'email' => 'admin@nasiuduk.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'no_hp' => '081234567890',
            'alamat' => 'Warung Nasi Uduk Pusat',
        ]);

        User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'no_hp' => '089876543210',
            'alamat' => 'Jl. Melati No. 10',
        ]);

        // 2. Kategori Menu
        $makanan = Category::create(['nama_kategori' => 'Makanan Utama']);
        $lauk = Category::create(['nama_kategori' => 'Lauk Pauk']);
        $minuman = Category::create(['nama_kategori' => 'Minuman']);

        // 3. Produk Menu Nasi Uduk Awal
        Product::create([
            'category_id' => $makanan->id,
            'nama_produk' => 'Nasi Uduk Ayam Goreng',
            'deskripsi' => 'Nasi uduk gurih santan dengan ayam goreng lengkuas, bihun, orek tempe, dan sambal kacang.',
            'harga' => 18000,
            'stok' => 25,
            'gambar' => null,
        ]);

        Product::create([
            'category_id' => $makanan->id,
            'nama_produk' => 'Nasi Uduk Telur Balado',
            'deskripsi' => 'Nasi uduk hangat dengan telur bulat balado pedas manis dan kerupuk.',
            'harga' => 13000,
            'stok' => 30,
            'gambar' => null,
        ]);

        Product::create([
            'category_id' => $lauk->id,
            'nama_produk' => 'Semur Jengkol Legit',
            'deskripsi' => 'Semur jengkol empuk berbumbu rempah khas Betawi.',
            'harga' => 10000,
            'stok' => 15,
            'gambar' => null,
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'nama_produk' => 'Es Teh Manis',
            'deskripsi' => 'Teh melati segar disajikan dingin dengan gula asli.',
            'harga' => 5000,
            'stok' => 50,
            'gambar' => null,
        ]);
    }
}