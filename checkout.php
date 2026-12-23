<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: ../auth/login.php");
    exit;
}

$product_id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
$ukuran     = isset($_REQUEST['ukuran']) ? htmlspecialchars(trim($_REQUEST['ukuran'])) : 'All Size';
$jumlah     = isset($_REQUEST['jumlah']) ? (int)$_REQUEST['jumlah'] : 1;

if ($jumlah < 1) {
    $jumlah = 1;
}

$query  = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    header("Location: katalog.php");
    exit;
}

if ($jumlah > $produk['stok']) {
    $jumlah = (int)$produk['stok'];
}

$total_harga       = $produk['harga'] * $jumlah;
$user_id           = (int)$_SESSION['user_id'];
$sukses            = false;
$order_id          = 0;
$metode_terpilih   = '';
$error             = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metode_terpilih = mysqli_real_escape_string($conn, $_POST['metode_pembayaran'] ?? '');
    $metode_valid    = ['QRIS', 'Transfer Bank'];

    if (!in_array($metode_terpilih, $metode_valid)) {
        $error = "Silakan pilih metode pembayaran (QRIS atau Transfer Bank).";
    } elseif ($produk['stok'] < $jumlah || $jumlah <= 0) {
        $error = "Maaf, stok produk tidak mencukupi.";
    } else {
        // Upload bukti pembayaran (opsional tapi disarankan)
        $nama_bukti = "";
        if (!empty($_FILES['bukti_pembayaran']['name'])) {
            $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];
            $nama_asli          = $_FILES['bukti_pembayaran']['name'];
            $tmp_file           = $_FILES['bukti_pembayaran']['tmp_name'];
            $ekstensi           = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensi_diizinkan)) {
                $error = "Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.";
            } else {
                $nama_bukti = 'bukti_' . time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $nama_asli);
                $tujuan     = "../assets/uploads/" . $nama_bukti;
                if (!move_uploaded_file($tmp_file, $tujuan)) {
                    $error = "Gagal mengupload bukti pembayaran.";
                }
            }
        }

        if (empty($error)) {
            $insert_order = mysqli_query($conn, "
                INSERT INTO orders (user_id, total_harga, metode_pembayaran, bukti_pembayaran, status)
                VALUES ($user_id, $total_harga, '$metode_terpilih', '$nama_bukti', 'Pending')
            ");

            if ($insert_order) {
                $order_id     = mysqli_insert_id($conn);
                $harga_satuan = $produk['harga'];

                $insert_item = mysqli_query($conn, "
                    INSERT INTO order_items (order_id, product_id, jumlah, harga)
                    VALUES ($order_id, $product_id, $jumlah, $harga_satuan)
                ");

                $update_stok = mysqli_query($conn, "
                    UPDATE products
                    SET stok = stok - $jumlah
                    WHERE id = $product_id
                ");

                if ($insert_item && $update_stok) {
                    $sukses = true;
                } else {
                    $error = "Gagal menyimpan detail pesanan: " . mysqli_error($conn);
                }
            } else {
                $error = "Gagal membuat pesanan: " . mysqli_error($conn);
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
    <title>Checkout | PUTSTORE</title>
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

<main class="flex-grow max-w-3xl mx-auto px-6 py-12 w-full">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <?php if ($sukses) : ?>
            <div class="text-center py-6">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl font-bold">
                    ✓
                </div>
                <h2 class="text-2xl font-extrabold text-navy mb-2">Pesanan Berhasil Dibuat!</h2>
                <p class="text-slate-500 mb-6">Terima kasih sudah berbelanja di PUTSTORE. Pesananmu akan segera diverifikasi admin.</p>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 max-w-md mx-auto text-left space-y-2 text-sm mb-8">
                    <p class="flex justify-between"><span class="text-slate-500">Nomor Pesanan</span> <strong class="text-navy">#ORD-<?= str_pad($order_id, 4, '0', STR_PAD_LEFT); ?></strong></p>
                    <p class="flex justify-between"><span class="text-slate-500">Pemesan</span> <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong></p>
                    <p class="flex justify-between"><span class="text-slate-500">Metode Pembayaran</span> <strong class="text-navy"><?= htmlspecialchars($metode_terpilih); ?></strong></p>
                    <p class="flex justify-between"><span class="text-slate-500">Total Pembayaran</span> <strong class="text-crimson">Rp <?= number_format($total_harga, 0, ',', '.'); ?></strong></p>
                    <p class="flex justify-between"><span class="text-slate-500">Status</span> <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold text-xs">Pending</span></p>
                </div>

                <a href="katalog.php" class="inline-block bg-crimson hover:bg-red-800 text-white font-semibold px-8 py-3 rounded-lg transition">
                    Lanjut Belanja
                </a>
            </div>
        <?php else : ?>
            <h2 class="text-2xl font-extrabold text-navy border-b border-slate-200 pb-4 mb-6">Ringkasan Checkout</h2>

            <?php if ($error) : ?>
                <div class="bg-red-50 border border-red-200 text-crimson px-4 py-3 rounded-lg mb-6 text-sm">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="flex flex-col sm:flex-row gap-5 items-center border-b border-slate-200 pb-6 mb-6">
                <?php if (!empty($produk['gambar'])) : ?>
                    <img src="../assets/uploads/<?= htmlspecialchars($produk['gambar']); ?>"
                         alt="<?= htmlspecialchars($produk['nama_produk']); ?>"
                         class="w-28 h-28 object-cover rounded-lg bg-slate-100 border border-slate-200">
                <?php endif; ?>

                <div class="space-y-1 text-center sm:text-left">
                    <h3 class="text-lg font-bold text-onyx"><?= htmlspecialchars($produk['nama_produk']); ?></h3>
                    <p class="text-sm text-slate-600">Ukuran: <strong class="text-navy"><?= $ukuran; ?></strong></p>
                    <p class="text-sm text-slate-600">Harga Satuan: Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></p>
                    <p class="text-sm text-slate-600">Jumlah Beli: <strong class="text-navy"><?= $jumlah; ?> pcs</strong></p>
                </div>
            </div>

            <div class="flex justify-between items-center bg-navy text-white px-5 py-4 rounded-xl mb-6">
                <span class="text-sm font-medium text-slate-300">Total Pembayaran</span>
                <span class="text-xl font-extrabold">Rp <?= number_format($total_harga, 0, ',', '.'); ?></span>
            </div>

            <form method="POST" action="" enctype="multipart/form-data" class="space-y-6">
                <input type="hidden" name="id" value="<?= $produk['id']; ?>">
                <input type="hidden" name="ukuran" value="<?= $ukuran; ?>">
                <input type="hidden" name="jumlah" value="<?= $jumlah; ?>">

                <!-- PILIHAN METODE PEMBAYARAN -->
                <div>
                    <label class="block text-sm font-bold text-navy mb-3">Pilih Metode Pembayaran</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="flex items-center gap-3 p-4 border-2 border-slate-200 rounded-xl cursor-pointer hover:border-navy transition has-[:checked]:border-crimson has-[:checked]:bg-red-50">
                            <input type="radio" name="metode_pembayaran" value="QRIS" required onchange="tampilkanInstruksi('QRIS')" class="accent-crimson w-4 h-4">
                            <div>
                                <p class="font-bold text-navy text-sm">QRIS</p>
                                <p class="text-xs text-slate-500"></p>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-4 border-2 border-slate-200 rounded-xl cursor-pointer hover:border-navy transition has-[:checked]:border-crimson has-[:checked]:bg-red-50">
                            <input type="radio" name="metode_pembayaran" value="Transfer Bank" required onchange="tampilkanInstruksi('Transfer Bank')" class="accent-crimson w-4 h-4">
                            <div>
                                <p class="font-bold text-navy text-sm">Transfer Bank</p>
                                <p class="text-xs text-slate-500">BCA /  BRI</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- INSTRUKSI QRIS -->
                <div id="box-qris" class="hidden bg-slate-50 border border-slate-200 rounded-xl p-5 text-center">
                    <p class="font-bold text-navy text-sm mb-2">Scan Kode QRIS di Bawah Ini</p>
                    <img src="../assets/images/qris.jpeg" alt="Kode QRIS PUTSTORE"
                         class="w-52 h-52 object-contain mx-auto border border-slate-300 rounded-lg bg-white p-2 mb-3"
                         onerror="this.style.display='none'; document.getElementById('qris-fallback').classList.remove('hidden');">
                    <p id="qris-fallback" class="hidden text-xs text-crimson mb-3">
                        (Letakkan gambar QRIS di <code>assets/images/qris.jpeg</code>)
                    </p>
                    <p class="text-xs text-slate-600">Total yang harus dibayar: <strong class="text-crimson">Rp <?= number_format($total_harga, 0, ',', '.'); ?></strong></p>
                </div>

                <!-- INSTRUKSI TRANSFER BANK -->
                <div id="box-transfer" class="hidden bg-slate-50 border border-slate-200 rounded-xl p-5 space-y-2 text-sm">
                    <p class="font-bold text-navy mb-2">Silakan Transfer ke Salah Satu Rekening Berikut:</p>
                    <p class="text-slate-700"><strong>BCA:</strong> 1234567890 a/n PUTSTORE</p>
                    <p class="text-slate-700"><strong>BRI:</strong> 098765432101234 a/n PUTSTORE</p>
                    <p class="text-xs text-slate-500 pt-1">Pastikan nominal sesuai: <strong class="text-crimson">Rp <?= number_format($total_harga, 0, ',', '.'); ?></strong></p>
                </div>

                <!-- UPLOAD BUKTI PEMBAYARAN -->
                <div id="box-bukti" class="hidden">
                    <label for="bukti_pembayaran" class="block text-sm font-bold text-navy mb-1.5">
                        Upload Bukti Pembayaran <span class="font-normal text-slate-500">(JPG/PNG/JPEG)</span>
                    </label>
                    <input type="file" id="bukti_pembayaran" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.webp"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-navy file:text-white hover:file:bg-crimson">
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <button type="submit"
                            class="flex-1 bg-crimson hover:bg-red-800 text-white font-semibold py-3 px-6 rounded-lg shadow transition">
                        Konfirmasi Pesanan
                    </button>
                    <a href="detail.php?id=<?= $produk['id']; ?>"
                       class="border border-navy text-navy hover:bg-navy hover:text-white font-semibold py-3 px-6 rounded-lg transition text-center">
                        Batal
                    </a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</main>

<footer class="bg-navy text-slate-300 text-center py-6 text-sm border-t-4 border-crimson">
    <p>&copy; 2026 PUTSTORE. All Rights Reserved.</p>
</footer>

<script>
function tampilkanInstruksi(metode) {
    const boxQris = document.getElementById('box-qris');
    const boxTransfer = document.getElementById('box-transfer');
    const boxBukti = document.getElementById('box-bukti');

    boxBukti.classList.remove('hidden');

    if (metode === 'QRIS') {
        boxQris.classList.remove('hidden');
        boxTransfer.classList.add('hidden');
    } else {
        boxTransfer.classList.remove('hidden');
        boxQris.classList.add('hidden');
    }
}
</script>

</body>
</html>
