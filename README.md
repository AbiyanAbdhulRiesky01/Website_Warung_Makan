# Website Warung Makan

Website Warung Makan adalah aplikasi kasir dan manajemen inventaris berbasis web yang dibuat menggunakan Laravel. Aplikasi ini dirancang untuk membantu pemilik warung atau restoran kecil dalam mengelola produk, kategori, transaksi, dan pelanggan dengan lebih mudah.

## Fitur Utama

- Autentikasi pengguna untuk admin dan staf
- Manajemen kategori produk
- Manajemen produk beserta harga dan stok
- Transaksi penjualan dengan detail setiap item
- Laporan transaksi untuk memantau penjualan
- Tampilan dashboard sederhana untuk ringkasan data

## Teknologi

- Laravel PHP Framework
- Blade template untuk tampilan frontend
- MySQL atau database lain yang didukung oleh Laravel
- Vite untuk pengelolaan aset frontend
- Tailwind CSS untuk styling

## Struktur Project

- `app/` berisi model, controller, dan logika aplikasi
- `database/migrations/` berisi migrasi database untuk tabel users, categories, products, transactions, dan transaction_details
- `resources/views/` berisi template tampilan untuk dashboard, halaman admin, dan halaman customer
- `routes/web.php` berisi rute aplikasi

## Cara Menjalankan

1. Clone repository ini
2. Jalankan `composer install`
3. Salin `.env.example` menjadi `.env` dan sesuaikan konfigurasi database
4. Jalankan `php artisan key:generate`
5. Jalankan migrasi dengan `php artisan migrate`
6. Jalankan server dengan `php artisan serve`
6. Jalankan server dengan `npm run dev`

## Tujuan

Aplikasi ini bertujuan untuk mempermudah manajemen operasional warung makan, mulai dari pencatatan barang hingga transaksi penjualan, sehingga pemilik usaha dapat fokus pada layanan dan pertumbuhan bisnis.
