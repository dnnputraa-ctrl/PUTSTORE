<?php
session_start();
require_once '../config/koneksi.php';

iif (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_kategori'])) {$nama_kategori = mysqli_real_escape_string($conn, trim($_POST['nama_kategori']));

    if (empty($nama_kategori)) {$error = "Nama kategori tidak boleh kosong.";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM categories WHERE nama_kategori = '$nama_kategori'");
        if (mysqli_num_rows($cek) > 0) {$error = "Kategori tersebut sudah ada.";
        } else {
            $insert = mysqli_query($conn, "INSERT INTO categories (nama_kategori) VALUES ('$nama_kategori')");
            if ($insert) {$pesan = "Kategori berhasil ditambahkan.";
            } else {
                $error = "Gagal menambahkan kategori: " . mysqli_error($conn);
            }
        }
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    $cek_produk = mysqli_query($conn, "SELECT id FROM products WHERE category_id = $id_hapus");
    if (mysqli_num_rows($cek_produk) > 0) {$error = "Kategori tidak bisa dihapus karena masih digunakan oleh produk.";
    } else {
        $delete = mysqli_query($conn, "DELETE FROM categories WHERE id = $id_hapus");
        if ($delete) {$pesan = "Kategori berhasil dihapus.";
        } else {
            $error = "Gagal menghapus kategori: " . mysqli_error($conn);
        }
    }
}

$q_kategori = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | PUTSTORE Admin</title>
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
            <li><a href="kategori.php" class="text-red-400 transition">Kategori</a></li>
            <li><a href="produk.php" class="hover:text-red-400 transition">Produk</a></li>
            <li><a href="pesanan.php" class="hover:text-red-400 transition">Pesanan</a></li>
            <li><a href="../index.php" class="px-3 py-1.5 rounded border border-slate-500 hover:border-white transition">Lihat Toko</a></li>
            <li><a href="../auth/logout.php" class="px-3 py-1.5 rounded bg-crimson text-white hover:bg-red-800 transition">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="flex-grow max-w-4xl mx-auto px-6 py-10 w-full">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-navy mb-1">Kelola Kategori</h1>
        <p class="text-slate-500">Tambah atau hapus kategori produk fashion pria.</p>
    </div>

    <?php if ($pesan) : ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-6 text-sm">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <?php if ($error) : ?>
        <div class="bg-red-50 border border-red-200 text-crimson px-4 py-3 rounded-lg mb-6 text-sm">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-8">
        <h3 class="font-bold text-navy mb-3">Tambah Kategori Baru</h3>
        <form method="POST" action="" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="nama_kategori" placeholder="Contoh: Outer, Jam Tangan, Tas..." required
                   class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
            <button type="submit" name="tambah_kategori"
                    class="bg-crimson hover:bg-red-800 text-white font-semibold px-6 py-2.5 rounded-lg transition text-sm">
                + Tambah
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-navy text-white font-bold">Daftar Kategori</div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <th class="px-6 py-3 w-16">No</th>
                    <th class="px-6 py-3">Nama Kategori</th>
                    <th class="px-6 py-3 w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                <?php $no = 1; ?>
                <?php while ($kat = mysqli_fetch_assoc($q_kategori)) : ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-slate-500"><?= $no++; ?></td>
                        <td class="px-6 py-4 font-bold text-navy"><?= htmlspecialchars($kat['nama_kategori']); ?></td>
                        <td class="px-6 py-4">
                            <a href="kategori.php?hapus=<?= $kat['id']; ?>"
                               class="text-crimson font-semibold hover:underline"
                               onclick="return confirm('Yakin ingin menghapus kategori ini?');">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
