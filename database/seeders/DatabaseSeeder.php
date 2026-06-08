<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Admin Warung',
            'email' => 'admin@warung.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Customer Warung',
            'email' => 'customer@warung.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // 2. Seed Categories
        $makanan = Category::create([
            'nama_kategori' => 'Makanan',
            'deskripsi' => 'Menu hidangan utama khas Nusantara yang mengenyangkan dan lezat.',
        ]);

        $minuman = Category::create([
            'nama_kategori' => 'Minuman',
            'deskripsi' => 'Pilihan minuman dingin dan hangat untuk menyegarkan tenggorokan Anda.',
        ]);

        $snack = Category::create([
            'nama_kategori' => 'Snack',
            'deskripsi' => 'Camilan tradisional hangat dan garing untuk menemani waktu santai.',
        ]);

        $dessert = Category::create([
            'nama_kategori' => 'Dessert',
            'deskripsi' => 'Menu penutup manis yang menyempurnakan santapan kuliner Anda.',
        ]);

        // 3. Seed Products
        // Makanan
        Product::create([
            'category_id' => $makanan->id,
            'nama_produk' => 'Nasi Goreng Spesial',
            'deskripsi' => 'Nasi goreng dengan bumbu khas warung dilengkapi telur mata sapi, irisan ayam, kerupuk, dan lalapan segar.',
            'harga' => 20000,
            'stok' => 50,
            'gambar' => 'nasi_goreng.png',
        ]);

        Product::create([
            'category_id' => $makanan->id,
            'nama_produk' => 'Sate Ayam Madura',
            'deskripsi' => '10 tusuk sate ayam empuk yang dibakar dengan arang, disiram saus kacang legit, kecap manis, dan bawang goreng.',
            'harga' => 25000,
            'stok' => 30,
            'gambar' => 'sate_ayam.png',
        ]);

        Product::create([
            'category_id' => $makanan->id,
            'nama_produk' => 'Ayam Goreng Kremes',
            'deskripsi' => 'Ayam goreng bumbu ungkep gurih dengan taburan kremesan yang super renyah, disajikan bersama sambal bajak.',
            'harga' => 22000,
            'stok' => 40,
            'gambar' => null,
        ]);

        Product::create([
            'category_id' => $makanan->id,
            'nama_produk' => 'Mie Goreng Jawa',
            'deskripsi' => 'Mie kuning kenyal dimasak dengan bumbu halus jawa, kol, sawi, telur orak-arik, dan suwiran ayam gurih.',
            'harga' => 18000,
            'stok' => 45,
            'gambar' => null,
        ]);

        // Minuman
        Product::create([
            'category_id' => $minuman->id,
            'nama_produk' => 'Es Teh Manis',
            'deskripsi' => 'Teh seduh tradisional dengan gula pasir murni dan es batu yang dingin menyegarkan.',
            'harga' => 5000,
            'stok' => 100,
            'gambar' => null,
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'nama_produk' => 'Jus Alpukat',
            'deskripsi' => 'Jus alpukat mentega segar yang kental dipadu dengan susu kental manis cokelat di sekeliling gelas.',
            'harga' => 12000,
            'stok' => 25,
            'gambar' => null,
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'nama_produk' => 'Wedang Jahe',
            'deskripsi' => 'Minuman tradisional hangat dari jahe emprit bakar geprek dengan sedikit gula merah.',
            'harga' => 8000,
            'stok' => 30,
            'gambar' => null,
        ]);

        // Snack
        Product::create([
            'category_id' => $snack->id,
            'nama_produk' => 'Tempe Mendoan',
            'deskripsi' => '4 lembar tempe lebar berbalut adonan tepung bumbu dengan irisan daun bawang, digoreng setengah matang.',
            'harga' => 10000,
            'stok' => 60,
            'gambar' => null,
        ]);

        Product::create([
            'category_id' => $snack->id,
            'nama_produk' => 'Bakwan Sayur',
            'deskripsi' => 'Bakwan renyah berisi kol, wortel, dan tauge, digoreng garing, disajikan hangat dengan cabai rawit.',
            'harga' => 8000,
            'stok' => 50,
            'gambar' => null,
        ]);

        // Dessert
        Product::create([
            'category_id' => $dessert->id,
            'nama_produk' => 'Pisang Goreng Keju',
            'deskripsi' => 'Pisang kepok manis digoreng tepung renyah, diberi taburan keju cheddar parut dan susu kental manis.',
            'harga' => 12000,
            'stok' => 30,
            'gambar' => null,
        ]);

        Product::create([
            'category_id' => $dessert->id,
            'nama_produk' => 'Es Campur',
            'deskripsi' => 'Es serut manis dengan isian buah kelapa muda, kolang-kaling, cincau hitam, pacar cina, tape, alpukat, sirup merah dan susu.',
            'harga' => 15000,
            'stok' => 25,
            'gambar' => null,
        ]);
    }
}
