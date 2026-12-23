<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$jml_produk    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"))['total'];
$jml_kategori  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories"))['total'];
$jml_pesanan   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'];
$jml_pelanggan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'pelanggan'"))['total'];

$q_pesanan = mysqli_query($conn, "
    SELECT orders.*, users.nama
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | PUTSTORE</title>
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

<!-- NAVBAR ADMIN -->
<header class="bg-navy text-white shadow-md sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between flex-wrap gap-4">
        <a href="dashboard.php" class="text-2xl font-extrabold tracking-wider">
            PUTSTORE<span class="text-crimson">.</span> <span class="text-xs font-medium text-slate-300 tracking-normal uppercase ml-1">Admin</span>
        </a>

        <ul class="flex items-center gap-6 text-sm font-medium">
            <li><a href="dashboard.php" class="text-red-400 transition">Dashboard</a></li>
            <li><a href="kategori.php" class="hover:text-red-400 transition">Kategori</a></li>
            <li><a href="produk.php" class="hover:text-red-400 transition">Produk</a></li>
            <li><a href="pesanan.php" class="hover:text-red-400 transition">Pesanan</a></li>
            <li><a href="../index.php" class="px-3 py-1.5 rounded border border-slate-500 hover:border-white transition">Lihat Toko</a></li>
            <li><a href="../auth/logout.php" class="px-3 py-1.5 rounded bg-crimson text-white hover:bg-red-800 transition">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="flex-grow max-w-7xl mx-auto px-6 py-10 w-full">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-navy mb-1">Dashboard Admin</h1>
        <p class="text-slate-500">Selamat datang kembali, <strong class="text-onyx"><?= htmlspecialchars($_SESSION['nama']); ?></strong>.</p>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm border-l-4 border-l-crimson">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Produk</p>
            <h2 class="text-3xl font-extrabold text-navy my-2"><?= $jml_produk; ?></h2>
            <a href="produk.php" class="text-sm font-semibold text-crimson hover:underline">Kelola Produk &rarr;</a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm border-l-4 border-l-navy">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Kategori</p>
            <h2 class="text-3xl font-extrabold text-navy my-2"><?= $jml_kategori; ?></h2>
            <a href="kategori.php" class="text-sm font-semibold text-navy hover:underline">Kelola Kategori &rarr;</a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm border-l-4 border-l-crimson">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pesanan</p>
            <h2 class="text-3xl font-extrabold text-navy my-2"><?= $jml_pesanan; ?></h2>
            <a href="pesanan.php" class="text-sm font-semibold text-crimson hover:underline">Lihat Pesanan &rarr;</a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm border-l-4 border-l-onyx">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pelanggan Terdaftar</p>
            <h2 class="text-3xl font-extrabold text-navy my-2"><?= $jml_pelanggan; ?></h2>
            <span class="text-sm text-slate-400">Akun aktif</span>
        </div>
    </div>

    <!-- PESANAN TERBARU -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-navy text-white flex justify-between items-center">
            <h3 class="font-bold">Pesanan Terbaru</h3>
            <a href="pesanan.php" class="text-xs text-slate-300 hover:text-white underline">Lihat Semua</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <th class="px-6 py-3">No. Pesanan</th>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Total Harga</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (mysqli_num_rows($q_pesanan) > 0) : ?>
                        <?php while ($row = mysqli_fetch_assoc($q_pesanan)) : ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-bold text-navy">#ORD-<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($row['nama'] ?? 'Pelanggan'); ?></td>
                                <td class="px-6 py-4 text-slate-500"><?= htmlspecialchars($row['tanggal_pesanan']); ?></td>
                                <td class="px-6 py-4 font-semibold text-crimson">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-navy border border-slate-200">
                                        <?= htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada pesanan masuk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<footer class="bg-navy text-slate-300 text-center py-6 text-sm border-t-4 border-crimson">
    <p>&copy; 2026 PUTSTORE. All Rights Reserved.</p>
</footer>

</body>
</html>
