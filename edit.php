<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) ||$_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$q_produk = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$produk   = mysqli_fetch_assoc($q_produk);

if (!$produk) {
    header("Location: produk.php");
    exit;
}

$q_kategori = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_kategori ASC");
$error      = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_produk = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));$category_id = (int)$_POST['category_id'];$harga       = (float)$_POST['harga'];$ukuran      = mysqli_real_escape_string($conn, trim($_POST['ukuran']));
    $warna       = mysqli_real_escape_string($conn, trim($_POST['warna']));$stok        = (int)$_POST['stok'];$deskripsi   = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $nama_gambar =$produk['gambar'];

    if (empty($nama_produk) ||$category_id <= 0 || $harga <= 0) {$error = "Nama produk, kategori, dan harga wajib diisi dengan benar.";
    } else {
        if (!empty($_FILES['gambar']['name'])) {$ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];
            $nama_file_asli     =$_FILES['gambar']['name'];
            $tmp_file           =$_FILES['gambar']['tmp_name'];
            $ekstensi           = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensi_diizinkan)) {$error = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
            } else {
                $nama_gambar_baru = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $nama_file_asli);
                $tujuan           = "../assets/uploads/" . $nama_gambar_baru;

                if (move_uploaded_file($tmp_file,$tujuan)) {
                    if (!empty($produk['gambar']) && file_exists("../assets/uploads/" . $produk['gambar'])) {
                        unlink("../assets/uploads/" . $produk['gambar']);
                    }
                    $nama_gambar =$nama_gambar_baru;
                } else {
                    $error = "Gagal mengupload gambar baru.";
                }
            }
        }

        if (empty($error)) {
            $update = mysqli_query($conn, "
                UPDATE products SET
                    category_id = $category_id,
                    nama_produk = '$nama_produk',
                    deskripsi   = '$deskripsi',
                    harga       = $harga,
                    ukuran      = '$ukuran',
                    warna       = '$warna',
                    stok        = $stok,
                    gambar      = '$nama_gambar'
                WHERE id = $id
            ");

            if ($update) {
                header("Location: produk.php?pesan=" . urlencode("Data produk berhasil diperbarui."));
                exit;
            } else {
                $error = "Gagal memperbarui produk: " . mysqli_error($conn);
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
    <title>Edit Produk | PUTSTORE Admin</title>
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
        <h1 class="text-3xl font-extrabold text-navy mb-1">Edit Produk</h1>
        <p class="text-slate-500">Perbarui informasi produk <strong class="text-onyx"><?= htmlspecialchars($produk['nama_produk']); ?></strong>.</p>
    </div>

    <?php if ($error) : ?>
        <div class="bg-red-50 border border-red-200 text-crimson px-4 py-3 rounded-lg mb-6 text-sm">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <form method="POST" action="" enctype="multipart/form-data" class="space-y-5">
            <div>
                <label for="nama_produk" class="block text-sm font-bold text-navy mb-1.5">Nama Produk</label>
                <input type="text" id="nama_produk" name="nama_produk" value="<?= htmlspecialchars($produk['nama_produk']); ?>" required
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="category_id" class="block text-sm font-bold text-navy mb-1.5">Kategori</label>
                    <select id="category_id" name="category_id" required
                            class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
                        <?php while ($kat = mysqli_fetch_assoc($q_kategori)) : ?>
                            <option value="<?= $kat['id']; ?>" <?= ($kat['id'] ==$produk['category_id']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($kat['nama_kategori']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label for="harga" class="block text-sm font-bold text-navy mb-1.5">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" value="<?= (float)$produk['harga']; ?>" min="1" required
                           class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="ukuran" class="block text-sm font-bold text-navy mb-1.5">Pilihan Ukuran</label>
                    <input type="text" id="ukuran" name="ukuran" value="<?= htmlspecialchars($produk['ukuran']); ?>"
                           class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
                </div>

                <div>
                    <label for="warna" class="block text-sm font-bold text-navy mb-1.5">Warna</label>
                    <input type="text" id="warna" name="warna" value="<?= htmlspecialchars($produk['warna']); ?>"
                           class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="stok" class="block text-sm font-bold text-navy mb-1.5">Stok</label>
                    <input type="number" id="stok" name="stok" value="<?= (int)$produk['stok']; ?>" min="0" required
                           class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
                </div>

                <div>
                    <label for="gambar" class="block text-sm font-bold text-navy mb-1.5">Ganti Foto (Kosongkan jika tetap)</label>
                    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-navy file:text-white hover:file:bg-crimson">
                    <?php if (!empty($produk['gambar'])) : ?>
                        <img src="../assets/uploads/<?= htmlspecialchars($produk['gambar']); ?>" class="w-24 h-24 object-cover rounded-lg border border-slate-200 mt-3" alt="">
                    <?php endif; ?>
                </div>
            
