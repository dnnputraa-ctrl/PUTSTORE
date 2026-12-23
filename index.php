<?php
session_start();
require_once 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store | Men's Collection</title>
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
        <a href="index.php" class="text-2xl font-extrabold tracking-wider">
            PUTSTORE<span class="text-crimson">.</span>
        </a>

        <ul class="flex items-center gap-6 text-sm font-medium">
            <li><a href="index.php" class="hover:text-red-400 transition">Home</a></li>

            <?php if (isset($_SESSION['user_id'])) : ?>
                <!-- Menu Collection hanya tampil jika sudah login -->
                <li><a href="pages/katalog.php" class="hover:text-red-400 transition">Collection</a></li>

                <?php if ($_SESSION['role'] === 'admin') : ?>
                    <li>
                        <a href="admin/dashboard.php" class="px-3 py-1.5 rounded bg-crimson text-white hover:bg-red-800 transition">
                            Admin
                        </a>
                    </li>
                <?php endif; ?>

                <li class="text-slate-300">Halo, <span class="text-white font-semibold"><?= htmlspecialchars($_SESSION['username']); ?></span></li>
                <li><a href="auth/logout.php" class="hover:text-red-400 transition">Logout</a></li>
            <?php else : ?>
                <!-- Jika belum login, hanya tampil tombol Login -->
                <li>
                    <a href="auth/login.php" class="px-4 py-2 rounded bg-crimson text-white hover:bg-red-800 transition">
                        Login
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main class="flex-grow">
    <!-- HERO SECTION -->
    <section class="bg-gradient-to-br from-navy via-onyx to-navy text-white py-24 px-6">
        <div class="max-w-5xl mx-auto text-center md:text-left">
            <p class="text-xs font-bold tracking-[0.25em] text-red-400 uppercase mb-3">
                MEN'S FASHION COLLECTION
            </p>
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">
                Upgrade Your<br>Everyday Style<span class="text-crimson">.</span>
            </h1>
            <p class="text-slate-300 text-lg max-w-xl mb-8">
                Temukan koleksi fashion pria dengan gaya modern, simpel, dan elegan.
            </p>
            <?php if (isset($_SESSION['user_id'])) : ?>
                <a href="pages/katalog.php" class="inline-block bg-crimson hover:bg-red-800 text-white font-semibold px-8 py-3.5 rounded shadow-lg transition">
                    Explore Collection
                </a>
            <?php else : ?>
                <a href="auth/login.php" class="inline-block bg-crimson hover:bg-red-800 text-white font-semibold px-8 py-3.5 rounded shadow-lg transition">
                    Login untuk Melihat Koleksi
                </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- BAGIAN KATEGORI & PRODUK (HANYA MUNCUL JIKA SUDAH LOGIN) -->
    <?php if (isset($_SESSION['user_id'])) : ?>

        <!-- CATEGORIES -->
        <section class="max-w-7xl mx-auto px-6 py-16 text-center">
            <h2 class="text-3xl font-bold text-navy mb-2">Our Categories</h2>
            <p class="text-slate-500 mb-8">Discover your favorite style.</p>

            <div class="flex flex-wrap justify-center gap-3">
                <?php
                $query = mysqli_query($conn, "SELECT * FROM categories");
                while ($category = mysqli_fetch_assoc($query)) {
                ?>
                    <a href="pages/katalog.php?kategori=<?= $category['id']; ?>"
                       class="px-5 py-2.5 rounded-full border border-navy text-navy font-medium text-sm hover:bg-navy hover:text-white transition">
                        <?= htmlspecialchars($category['nama_kategori']); ?>
                    </a>
                <?php } ?>
            </div>
        </section>

        <!-- FEATURED COLLECTION -->
        <section class="bg-slate-50 py-16 px-6">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-navy mb-2">Featured Collection</h2>
                    <p class="text-slate-500">Explore our latest men's fashion.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 4");
                    while ($product = mysqli_fetch_assoc($query)) {
                    ?>
                        <article class="bg-white rounded-xl overflow-hidden shadow-sm border border-slate-200 hover:shadow-lg transition flex flex-col">
                            <div class="h-64 bg-slate-100 overflow-hidden">
                                <?php if (!empty($product['gambar'])) { ?>
                                    <img
                                        src="assets/uploads/<?= htmlspecialchars($product['gambar']); ?>"
                                        alt="<?= htmlspecialchars($product['nama_produk']); ?>"
                                        class="w-full h-full object-cover hover:scale-105 transition duration-300"
                                    >
                                <?php } else { ?>
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">
                                        No Image
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="p-5 flex flex-col flex-grow">
                                <h3 class="text-lg font-bold text-onyx mb-1">
                                    <?= htmlspecialchars($product['nama_produk']); ?>
                                </h3>
                                <p class="text-crimson font-semibold mb-4">
                                    Rp <?= number_format($product['harga'], 0, ',', '.'); ?>
                                </p>
                                <a href="pages/detail.php?id=<?= $product['id']; ?>"
                                   class="mt-auto text-center bg-onyx hover:bg-crimson text-white text-sm font-semibold py-2.5 rounded transition">
                                    Lihat Detail
                                </a>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            </div>
        </section>

    <?php else : ?>

        <!-- TAMPILAN JIKA BELUM LOGIN -->
        <section class="max-w-3xl mx-auto px-6 py-20 text-center">
            <h2 class="text-2xl font-bold text-navy mb-3">Akses Koleksi Eksklusif</h2>
            <p class="text-slate-500 mb-6">
                Silakan masuk ke akun Anda terlebih dahulu untuk melihat daftar kategori dan koleksi produk terbaru dari PUTSTORE.
            </p>
            <a href="auth/login.php" class="inline-block bg-crimson hover:bg-red-800 text-white font-semibold px-8 py-3 rounded shadow transition">
                Login Sekarang
            </a>
        </section>

    <?php endif; ?>
</main>

<!-- FOOTER -->
<footer class="bg-navy text-slate-300 text-center py-6 text-sm border-t-4 border-crimson">
    <p>&copy; 2026 PUTSTORE. All Rights Reserved.</p>
</footer>

</body>
</html>
