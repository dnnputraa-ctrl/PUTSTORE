<?php
session_start();
require_once '../config/koneksi.php';

// Proteksi halaman khusus admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Ambil nama file gambar produk sebelum dihapus
    $q = mysqli_query($conn, "SELECT gambar FROM products WHERE id = $id");
    $produk = mysqli_fetch_assoc($q);

    if ($produk) {
        // Hapus data produk dari database
        $delete = mysqli_query($conn, "DELETE FROM products WHERE id = $id");

        if ($delete) {
            // Hapus file foto dari folder uploads jika ada
            if (!empty($produk['gambar']) && file_exists("../assets/uploads/" . $produk['gambar'])) {
                unlink("../assets/uploads/" . $produk['gambar']);
            }
            header("Location: produk.php?pesan=" . urlencode("Produk berhasil dihapus."));
            exit;
        }
    }
}

header("Location: produk.php");
exit;
?>