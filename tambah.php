<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$error = "";
$q_kategori = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_kategori ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {$nama_produk = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $category_id = (int)$_POST['category_id'];
    $harga       = (float)$_POST['harga'];
    $ukuran      = mysqli_real_escape_string($conn, trim($_POST['ukuran']));$warna       = mysqli_real_escape_string($conn, trim($_POST['warna']));
    $stok        = (int)$_POST['stok'];
    $deskripsi   = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));$nama_gambar = "";

    if (empty($nama_produk) \vert{}\vert{}$category_id <= 0 || $harga <= 0) {$error = "Nama produk, kategori, dan harga wajib diisi dengan benar.";
    } else {
        if (!empty($_FILES['gambar']['name'])) {$ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];
            $nama_file_asli     =$_FILES['gambar']['name'];
            $tmp_file           =$_FILES['gambar']['tmp_name'];
            $ekstensi           = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensi_diizinkan)) {$error = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
            } else {
                $nama_gambar = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $nama_file_asli);
                $tujuan      = "../assets/uploads/" . $nama_gambar;

                if (!move_uploaded_file($tmp_file, $tujuan)) {$error = "Gagal mengupload gambar ke folder assets/uploads/.";
                }
            }
        }

        if (empty($error)) {
            $insert = mysqli_query($conn, "
                INSERT INTO products (category_id, nama_produk, deskripsi, harga, ukuran, warna, stok, gambar)
                VALUES ($category_id, '$nama_produk', '$deskripsi',$harga, '$ukuran', '$warna', $stok, '$nama_gambar')
            ");

            if ($insert) {
                header("Location: produk.php?pesan=" . urlencode("Produk baru berhasil ditambahkan."));
                exit;
            } else {
                $error = "Gagal menyimpan produk: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | PUTSTORE Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        crimson: '#8B0000',
                        navy: '#0F172A',
                        onyx: '#111111',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-onyx font-sans antialiased flex flex-col min-h-screen">

<header class="bg-navy text-white shadow-md sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between flex-wrap gap-4">
        <a href="dashboard.php" class="text-2xl font-extrabold tracking-wider">
            PUTSTORE<span class="text-crimson">.</span> <span class="text-xs font-medium text-slate-300 tracking-normal uppercase ml-1">Admin</span>
        </a>

        <ul class="flex items-center gap-6 text-sm font-medium">
            <li><a href="dashboard.php" class="hover:text-red-400 transition">Dashboard</a></li>
            <li><a href="kategori.php" class="hover:text-red-400 transition">Kategori</a></li>
            <li><a href="produk.php" class="text-red-400 transition">Produk</a></li>
            <li><a href="pesanan.php" class="hover:text-red-400 transition">Pesanan</a></li>
            <li><a href="../index.php" class="px-3 py-1.5 rounded border border-slate-500 hover:border-white transition">Lihat Toko</a></li>
            <li><a href="../auth/logout.php" class="px-3 py-1.5 rounded bg-crimson text-white hover:bg-red-800 transition">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="flex-grow max-w-3xl mx-auto px-6 py-10 w-full">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-navy mb-1">Tambah Produk Baru</h1>
        <p class="text-slate-500">Isi detail produk fashion yang akan dijual.</p>
    </div>

    <?php if ($error) : ?>
        <div class="bg-red-50 border border-red-200 text-crimson px-4 py-3 rounded-lg mb-6 text-sm">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <form method="
