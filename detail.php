<?php
session_start();

// Proteksi: wajib login untuk melihat katalog / detail produk
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = mysqli_query($conn, "
    SELECT products.*, categories.nama_kategori
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    WHERE products.id = $id
");

$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    header("Location: katalog.php");
    exit;
}

$daftar_ukuran = !empty($produk['ukuran']) ? explode(',', $produk['ukuran']) : ['All Size'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produk['nama_produk']); ?> | PUTSTORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        crimson: '#8B0000', // Merah Tua
                        navy: '#0F172A',    // Biru Navy
                        onyx: '#111111',    // Hitam
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-onyx font-sans antialiased flex flex-col min-h-screen">

<!-- NAVBAR -->
<header class="bg-navy text-white shadow-md sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="../index.php" class="text-2xl font-extrabold tracking-wider">
            PUTSTORE<span class="text-crimson">.</span>
        </a>

        <ul class="flex items-center gap-6 text-sm font-medium">
            <li><a href="../index.php" class="hover:text-red-400 transition">Home</a></li>
            <li><a href="katalog.php" class="hover:text-red-400 transition">Collection</a></li>
            <?php if (isset($_SESSION['user_id'])) : ?>
                <?php if ($_SESSION['role'] === 'admin') : ?>
                    <li>
                        <a href="../admin/dashboard.php" class="px-3 py-1.5 rounded bg-crimson text-white hover:bg-red-800 transition">
                            Admin
                        </a>
                    </li>
                <?php endif; ?>
                <li class="text-slate-300">Halo, <span class="text-white font-semibold"><?= htmlspecialchars($_SESSION['username']); ?></span></li>
                <li><a href="../auth/logout.php" class="hover:text-red-400 transition">Logout</a></li>
            <?php else : ?>
                <li>
                    <a href="../auth/login.php" class="px-4 py-2 rounded bg-crimson text-white hover:bg-red-800 transition">
                        Login
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main class="flex-grow max-w-6xl mx-auto px-6 py-12 w-full">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-2">
        <!-- GAMBAR PRODUK -->
        <div class="bg-slate-100 flex items-center justify-center p-6 md:p-10">
            <?php if (!empty($produk['gambar'])) : ?>
                <img
                    src="../assets/uploads/<?= htmlspecialchars($produk['gambar']); ?>"
                    alt="<?= htmlspecialchars($produk['nama_produk']); ?>"
                    class="w-full max-h-[460px] object-contain rounded-lg"
                >
            <?php else : ?>
                <div class="h-80 flex items-center justify-center text-slate-400">No Image</div>
            <?php endif; ?>
        </div>

        <!-- DETAIL INFO -->
        <div class="p-8 md:p-10 flex flex-col justify-center">
            <span class="inline-block self-start px-3 py-1 rounded-full bg-navy text-white text-xs font-semibold uppercase tracking-wider mb-3">
                <?= htmlspecialchars($produk['nama_kategori'] ?? 'Fashion'); ?>
            </span>

            <h1 class="text-3xl font-extrabold text-onyx mb-2">
                <?= htmlspecialchars($produk['nama_produk']); ?>
            </h1>

            <p class="text-2xl font-bold text-crimson mb-5">
                Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
            </p>

            <p class="text-slate-600 leading-relaxed mb-6">
                <?= nl2br(htmlspecialchars($produk['deskripsi'] ?: 'Tidak ada deskripsi produk.')); ?>
            </p>

            <div class="border-t border-b border-slate-200 py-4 mb-6 space-y-2 text-sm">
                <p><span class="font-bold text-navy">Warna:</span> <?= htmlspecialchars($produk['warna'] ?: '-'); ?></p>
                <p>
                    <span class="font-bold text-navy">Stok Tersedia:</span>
                    <span class="<?= ($produk['stok'] > 0) ? 'text-emerald-700 font-semibold' : 'text-crimson font-semibold'; ?>">
                        <?= (int)$produk['stok']; ?> pcs
                    </span>
                </p>
            </div>

            <?php if ($produk['stok'] > 0) : ?>
                <form action="checkout.php" method="GET" class="space-y-4">
                    <input type="hidden" name="id" value="<?= $produk['id']; ?>">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="ukuran" class="block text-sm font-bold text-navy mb-1.5">Pilih Ukuran</label>
                            <select name="ukuran" id="ukuran" required
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
                                <?php foreach ($daftar_ukuran as $uk) : ?>
                                    <option value="<?= htmlspecialchars(trim($uk)); ?>">
                                        <?= htmlspecialchars(trim($uk)); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="jumlah" class="block text-sm font-bold text-navy mb-1.5">Jumlah Beli</label>
                            <input
                                type="number"
                                name="jumlah"
                                id="jumlah"
                                value="1"
                                min="1"
                                max="<?= (int)$produk['stok']; ?>"
                                required
                                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy"
                            >
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-4">
                        <button type="submit"
                                class="flex-1 bg-crimson hover:bg-red-800 text-white font-semibold py-3 px-6 rounded-lg shadow transition">
                            Beli Sekarang
                        </button>
                        <a href="katalog.php"
                           class="border border-navy text-navy hover:bg-navy hover:text-white font-semibold py-3 px-6 rounded-lg transition text-center">
                            Kembali
                        </a>
                    </div>
                </form>
            <?php else : ?>
                <p class="text-crimson font-bold mb-4">Maaf, stok produk ini sedang habis.</p>
                <a href="katalog.php"
                   class="inline-block self-start border border-navy text-navy hover:bg-navy hover:text-white font-semibold py-2.5 px-6 rounded-lg transition">
                    Kembali ke Katalog
                </a>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- FOOTER -->
<footer class="bg-navy text-slate-300 text-center py-6 text-sm border-t-4 border-crimson">
    <p>&copy; 2026 PUTSTORE. All Rights Reserved.</p>
</footer>

</body>
</html>
