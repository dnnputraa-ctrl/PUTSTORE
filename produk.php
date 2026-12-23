<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT products.*, categories.nama_kategori
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    ORDER BY products.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | PUTSTORE Admin</title>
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

<main class="flex-grow max-w-7xl mx-auto px-6 py-10 w-full">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-navy mb-1">Kelola Produk</h1>
            <p class="text-slate-500">Daftar seluruh produk fashion pria di PUTSTORE.</p>
        </div>
        <a href="tambah.php" class="bg-crimson hover:bg-red-800 text-white font-semibold px-6 py-3 rounded-lg shadow transition text-sm">
            + Tambah Produk
        </a>
    </div>

    <?php if (isset($_GET['pesan'])) : ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-6 text-sm">
            <?= htmlspecialchars($_GET['pesan']); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-navy text-white text-xs uppercase tracking-wider">
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-5 py-3.5">Gambar</th>
                        <th class="px-5 py-3.5">Nama Produk</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Harga</th>
                        <th class="px-5 py-3.5">Ukuran & Warna</th>
                        <th class="px-5 py-3.5">Stok</th>
                        <th class="px-5 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (mysqli_num_rows($query) > 0) : ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4 text-slate-500"><?= $no++; ?></td>
                                <td class="px-5 py-4">
                                    <?php if (!empty($row['gambar'])) : ?>
                                        <img src="../assets/uploads/<?= htmlspecialchars($row['gambar']); ?>" class="w-14 h-14 object-cover rounded-lg border border-slate-200 bg-slate-100" alt="">
                                    <?php else : ?>
                                        <span class="text-slate-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4 font-bold text-navy"><?= htmlspecialchars($row['nama_produk']); ?></td>
                                <td class="px-5 py-4"><?= htmlspecialchars($row['nama_kategori'] ?? '-'); ?></td>
                                <td class="px-5 py-4 font-semibold text-crimson">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td class="px-5 py-4 text-xs text-slate-600">
                                    Ukuran: <?= htmlspecialchars($row['ukuran'] ?: '-'); ?><br>
                                    Warna: <?= htmlspecialchars($row['warna'] ?: '-'); ?>
                                </td>
                                <td class="px-5 py-4 font-medium"><?= (int)$row['stok']; ?> pcs</td>
                                <td class="px-5 py-4 space-x-3">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="text-navy font-bold hover:underline">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id']; ?>"
                                       class="text-crimson font-bold hover:underline"
                                       onclick="return confirm('Yakin ingin menghapus produk ini?');">
                                       Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-slate-400">Belum ada produk.</td>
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
