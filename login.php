<?php
session_start();
require_once '../config/koneksi.php';

// Jika sudah login, arahkan sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = mysqli_real_escape_string($conn, trim($_POST['identity']));
    $password = $_POST['password'];

    if (empty($identity) || empty($password)) {
        $error = "Username/Email dan Password wajib diisi.";
    } else {
        $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$identity' OR email = '$identity' LIMIT 1");
        $user  = mysqli_fetch_assoc($query);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['nama']     = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $user['role'];

            if (isset($_SESSION['redirect_after_login'])) {
                $tujuan = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("Location: $tujuan");
            } elseif ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        } else {
            $error = "Username/Email atau Password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PUTSTORE</title>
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
        </ul>
    </nav>
</header>

<main class="flex-grow flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-navy mb-2">Masuk Akun</h1>
            <p class="text-sm text-slate-500">Selamat datang kembali di PUTSTORE.</p>
        </div>

        <?php if ($error) : ?>
            <div class="bg-red-50 border border-red-200 text-crimson px-4 py-3 rounded-lg mb-6 text-sm">
                <?= htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-5">
            <div>
                <label for="identity" class="block text-sm font-bold text-navy mb-1.5">Username atau Email</label>
                <input type="text" id="identity" name="identity" required placeholder="Masukkan username atau email"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-navy mb-1.5">Password</label>
                <input type="password" id="password" name="password" required placeholder="Masukkan password"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-navy focus:ring-1 focus:ring-navy">
            </div>

            <button type="submit"
                    class="w-full bg-crimson hover:bg-red-800 text-white font-semibold py-3 rounded-lg shadow transition">
                Masuk
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            Belum punya akun?
            <a href="register.php" class="text-navy font-bold hover:text-crimson underline transition">Daftar sekarang</a>
        </p>
    </div>
</main>

<!-- FOOTER -->
<footer class="bg-navy text-slate-300 text-center py-6 text-sm border-t-4 border-crimson">
    <p>&copy; 2026 PUTSTORE. All Rights Reserved.</p>
</footer>

</body>
</html>
