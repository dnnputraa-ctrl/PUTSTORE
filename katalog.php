<?php
session_start();

// Proteksi: wajib login untuk melihat katalog / detail produk
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';


// Cek apakah ada filter kategori dari URL (?kategori=id)
$kategori_id = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

if ($kategori_id > 0) {
    $query = mysqli_query($conn, "
        SELECT products.*, categories.nama_kategori
        FROM products
        LEFT JOIN categories ON products.category_id = categories.id
        WHERE products.category_id = $kategori_id
        ORDER BY products.id DESC
    ");
} else {
    $query = mysqli_query($conn, "
        SELECT products.*, categories.nama_kategori
        FROM products
        LEFT JOIN categories ON products.category_id = categories.id
        ORDER BY products.id DESC
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog | PUTSTORE</title>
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
<body class="bg-white text-onyx font-sans antialiased flex flex-col min-h-screen">

<!-- NAVBAR -->
<header class="bg-navy text-white shadow-md sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="../index.php" class="text-2xl font-extrabold tracking-wider">
            PUTSTORE<span class="text-crimson">.</span>
        </a>

        <ul class="flex items-center gap-6 text-sm font-medium">
            <li><a href="../index.php" class="hover:text-red-400 transition">Home</a></li>
            <li><a href="katalog.php" class="text-red-400 transition">Collection</a></li>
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

<main class="flex-grow">
    <!-- HEADER & FILTER KATEGORI -->
    <section class="bg-slate-50 border-b border-slate-200 py-12 px-6 text-center">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl md:text-4xl font-extrabold text-navy mb-2">Our Collection</h1>
            <p class="text-slate-500 mb-8">Temukan fashion pria favoritmu.</p>

            <div class="flex flex-wrap justify-center gap-3">
                <a href="katalog.php"
                   class="px-5 py-2 rounded-full text-sm font-medium border transition <?= ($kategori_id === 0) ? 'bg-crimson border-crimson text-white shadow' : 'border-navy text-navy hover:bg-navy hover:text-white'; ?>">
                    Semua
                </a>
                <?php
                $q_kat = mysqli_query($conn, "SELECT * FROM categories");
                while ($kat = mysqli_fetch_assoc($q_kat)) {$is_active = ($kategori_id === (int)$kat['id']);
                ?>
                    <a href="katalog.php?kategori=<?= $kat['id']; ?>"
                       class="px-5 py-2 rounded-full text-sm font-medium border transition <?= $is_active ? 'bg-crimson border-crimson text-white shadow' : 'border-navy text-navy hover:bg-navy hover:text-white'; ?>">
                        <?= htmlspecialchars($kat['nama_kategori']); ?>
                    </a>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- DAFTAR PRODUK -->
    <section class="max-w-7xl mx-auto px-6 py-14">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php if (mysqli_num_rows($query) > 0) : ?>
                <?php while ($produk = mysqli_fetch_assoc($query)) : ?>
                    <article class="bg-white rounded-xl overflow-hidden shadow-sm border border-slate-200 hover:shadow-lg transition flex flex-col">
                        <div class="h-64 bg-slate-100 overflow-hidden">
                            <?php if (!empty($produk['gambar'])) : ?>
                                <img
                                    src="../assets/uploads/<?= htmlspecialchars($produk['gambar']); ?>"
                                    alt="<?= htmlspecialchars($produk['nama_produk']); ?>"
                                    class="w-full h-full object-cover hover:scale-105 transition duration-300"
                                >
                            <?php else : ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">
                                    No Image
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="p-5 flex flex-col flex-grow">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">
                                <?= htmlspecialchars($produk['nama_kategori'] ?? 'Fashion'); ?>
                            </span>
                            <h3 class="text-lg font-bold text-onyx mb-1">
                                <?= htmlspecialchars($produk['nama_produk']); ?>
                            </h3>
                            <p class="text-crimson font-semibold mb-4">
                                Rp <?= number_format($produk['harga'], 0, ',', '.'); ?>
                            </p>
                            <a href="detail.php?id=<?= $produk['id']; ?>"
                               class="mt-auto text-center bg-onyx hover:bg-crimson text-white text-sm font-semibold py-2.5 rounded transition">
                                Lihat Detail
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="col-span-full text-center py-16">
                    <p class="text-slate-500 text-lg">Belum ada produk untuk kategori ini.</p>
                    <a href="katalog.php" class="inline-block mt-4 px-6 py-2.5 rounded bg-navy text-white text-sm font-semibold hover:bg-crimson transition">
                        Lihat Semua Produk
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- FOOTER -->
<footer class="bg-navy text-slate-300 text-center py-6 text-sm border-t-4 border-crimson">
    <p>&copy; 2026 PUTSTORE. All Rights Reserved.</p>
</footer>

</body>
</html>
