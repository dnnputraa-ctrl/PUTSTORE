<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "fashion_store";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    error_log("Koneksi MySQL gagal: " . mysqli_connect_error());
    die("Koneksi database gagal. Silakan periksa konfigurasi server.");
}

mysqli_set_charset($conn, "utf8mb4");
