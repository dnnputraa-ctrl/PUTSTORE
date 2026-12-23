<?php
session_start();
require_once '../config/koneksi.php';

$error  = "";
$sukses = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {$nama       = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $username   = mysqli_real_escape_string($conn, trim($_POST['username']));$email      = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password   =$_POST['password'];
    $konfirmasi =$_POST['konfirmasi_password'];

    if (empty($nama) || empty($username) \vert{}\vert{} empty($email) || empty($password)) {$error = "Semua kolom wajib diisi.";
    } elseif ($password !== $konfirmasi) {$error = "Password dan Konfirmasi Password tidak cocok.";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' OR email = '$email'");
        if (mysqli_num_rows($cek) > 0) {$error = "Username atau Email sudah terdaftar.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_query($conn, "
                INSERT INTO users (nama, username, email, password, role)
                VALUES ('$nama', '$username', '$email', '$password_hash', 'pelanggan')
            ");

            if ($insert) {$sukses = "Pendaftaran berhasil! Silakan login.";
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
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
    <title>Register | PUTSTORE</title>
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
<header class="bg-navy text-white shadow-md">
    <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="../index.php" class="text-2xl font-extrabold tracking-wider">
            PUTSTORE<span class="text-crimson">.</span>
        </a>
        <ul class="flex items-center gap-6 text-sm font-medium">
            <li><a href="../index.php" class="hover:text-red-400 transition">Home</a></li>
            <li><a href="../pages/katalog.php" class="hover:text-red-400 transition">Collection</a></li>
            <li>
                <a href="login.php" class="px-4 py-2 rounded bg-crimson text-white hover:bg-red-800 transition">Login</a>
            </li>
        </ul>
    </nav>
</header>

<main class="flex-grow flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-navy mb-2">Daftar Akun</h1>
            <p class="text-sm text-slate-500">Buat akun baru di PUTSTORE.</p>
        </div>

        <?php if ($error) : ?>
            <div class="bg-red-50 border border-red-200 text-crimson px-4 py-3 rounded-lg mb-6 text-sm">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($sukses) : ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-6 text-sm">
                <?= htmlspecialchars($sukses); ?>
                <a href="login.php" class="font-bold underline ml-1">Klik di sini untuk Login</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-4">
            <div>
                <label for="nama" class="block text-sm font-bold text-navy mb-1.5">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
            </div>

            <div>
                <label for="username" class="block text-sm font-bold text-navy mb-1.5">Username</label>
                <input type="text" id="username" name="username" required placeholder="Masukkan username"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
            </div>

            <div>
                <label for="email" class="block text-sm font-bold text-navy mb-1.5">Email</label>
                <input type="email" id="email" name="email" required placeholder="nama@email.com"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-navy mb-1.5">Password</label>
                <input type="password" id="password" name="password" required placeholder="Buat password"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
            </div>

            <div>
                <label for="konfirmasi_password" class="block text-sm font-bold text-navy mb-1.5">Konfirmasi Password</label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" required placeholder="Ulangi password"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
            </div>

            <button type="submit"
                    class="w-full bg-crimson hover:bg-red-800 text-white font-semibold py-3 rounded-lg shadow transition mt-2">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            Sudah punya akun?
            <a href="login.php" class="text-navy font-bold hover:text-crimson underline transition">Login di sini</a>
        </p>
    </div>
</main>

<!-- FOOTER -->
<footer class="bg-navy text-
