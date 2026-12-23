<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$pesan = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id     = (int)$_POST['order_id'];
    $status_baru  = mysqli_real_escape_string($conn, $_POST['status']);$status_valid = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];

    if (in_array($status_baru,$status_valid)) {
        $update = mysqli_query($conn, "UPDATE orders SET status = '$status_baru' WHERE id =$order_id");
        if ($update) {$pesan = "Status pesanan #ORD-" . str_pad($order_id, 4, '0', STR_PAD_LEFT) . " berhasil diperbarui menjadi $status_baru.";
        } else {
            $error = "Gagal memperbarui status: " . mysqli_error($conn);
        }
    }
}

$q_pesanan = mysqli_query($conn, "
    SELECT orders.*, users.nama AS nama_pelanggan, users.email
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan | PUTSTORE Admin</title>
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
            <li><a href="produk.php" class="hover:text-red-400 transition">Produk</a></li>
            <li><a href="pesanan.php" class="text-red-400 transition">Pesanan</a></li>
            <li><a href="../index.php" class="px-3 py-1.5 rounded border border-slate-500 hover:border-white transition">Lihat Toko</a></li>
            <li><a href="../auth/logout.php" class="px-3 py-1.5 rounded bg-crimson text-white hover:bg-red-800 transition">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="flex-grow max-w-7xl mx-auto px-6 py-10 w-full">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-navy mb-1">Kelola Pesanan</h1>
        <p class="text-slate-500">Pantau pesanan pelanggan, cek bukti pembayaran, dan perbarui status pengiriman.</p>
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

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-navy text-white text-xs uppercase tracking-wider">
                        <th class="px-5 py-3.5">No. Pesanan</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Detail Item</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Total Harga</th>
                        <th class="px-5 py-3.5">Pembayaran</th>
                        
