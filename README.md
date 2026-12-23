# PUTSTORE - Fashion Store Website

Aplikasi web e-commerce toko fashion pria **PUTSTORE** yang dibangun menggunakan PHP Native, MySQL, dan Tailwind CSS (dijalankan di lingkungan lokal XAMPP).

## Fitur Utama

### Halaman Pengunjung & Pelanggan
- **Beranda (`index.php`):** Menampilkan hero banner, daftar kategori produk, dan koleksi produk terbaru[cite: 8].
- **Katalog Produk (`pages/katalog.php`):** Menampilkan produk fashion pria dengan filter kategori (diakses setelah login)[cite: 8].
- **Detail Produk (`pages/detail.php`):** Menampilkan foto, kategori, harga, deskripsi, stok, pilihan ukuran, dan jumlah pembelian (diakses setelah login)[cite: 8].
- **Autentikasi (`auth/`):** Registrasi akun pelanggan (`register.php`), login multi-role (`login.php`), dan logout (`logout.php`)[cite: 8].
- **Checkout (`pages/checkout.php`):** Ringkasan pesanan, pemilihan metode pembayaran (**QRIS** dan **Transfer Bank**), instruksi bayar dinamis (QRIS dari `assets/images/qris.jpeg` dan rekening transfer), upload bukti pembayaran (`assets/uploads/`), penyimpanan ke `orders` & `order_items`, serta pengurangan stok produk.

### Halaman Administrator (`admin/`)
- **Dashboard (`dashboard.php`):** Ringkasan statistik produk, kategori, pesanan masuk, pelanggan terdaftar, dan riwayat pesanan terbaru[cite: 8].
- **Kelola Kategori (`kategori.php`):** Tambah dan hapus kategori produk[cite: 8].
- **Kelola Produk (`produk.php`, `tambah.php`, `edit.php`, `hapus.php`):** CRUD produk lengkap beserta upload dan pembaruan foto produk[cite: 8].
- **Kelola Pesanan (`pesanan.php`):** Melihat rincian item pesanan pelanggan, kolom **Pembayaran** (metode & tautan bukti bayar), serta memperbarui status (`Pending`, `Diproses`, `Selesai`, `Dibatalkan`)[cite: 8].

## Struktur Aset Penting
- `assets/images/qris.jpeg`: Gambar kode QRIS untuk checkout.
- `assets/uploads/`: Penyimpanan foto produk dan bukti pembayaran pelanggan[cite: 8].
- `database.sql`: Skema awal database MySQL[cite: 8].

## Cara Menjalankan Proyek
1. Pastikan folder proyek berada di `C:\xampp\htdocs\fashion-store`[cite: 8].
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel[cite: 8].
3. Buka `http://localhost/phpmyadmin`, buat database `fashion_store`, lalu import `database.sql`[cite: 8].
4. Pastikan tabel `orders` memiliki kolom `metode_pembayaran` dan `bukti_pembayaran` (jika belum ada saat import ulang, jalankan `ALTER TABLE` yang sesuai).
5. Sesuaikan kredensial koneksi di `config/koneksi.php`[cite: 8].
6. Akses aplikasi melalui `http://localhost/fashion-store/`[cite: 8].

## Catatan Keamanan & Status Pengembangan
- Proyek ini ditujukan untuk pengembangan/tugas lokal; sebelum dipindah ke lingkungan produksi, pastikan *prepared statement*, validasi MIME/ukuran upload, serta otorisasi di seluruh endpoint admin sudah konsisten.
- Jangan menyimpan kredensial asli atau file sensitif di dalam repositori.
