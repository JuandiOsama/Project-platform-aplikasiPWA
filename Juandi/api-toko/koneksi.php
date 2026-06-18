<?php
// 1. Pengaturan CORS Centrally (Mengatasi Error CORS Preflight)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// Tangani Preflight Request OPTIONS
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 2. Deklarasi parameter koneksi (Auto-deteksi Local vs Production)
$isLocal = (isset($_SERVER['HTTP_HOST']) && ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1')) || (php_sapi_name() === 'cli');

if ($isLocal) {
    // Pengaturan Database Lokal (XAMPP)
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "db_toko";
} else {
    // Pengaturan Database Hosting (InfinityFree)
    $host = "sql204.infinityfree.com";
    $user = "if0_41704956";
    $pass = "Elangtepar123";
    $db   = "if0_41704956_db_toko";
}

// Membuka jembatan koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek jika koneksi gagal
if (!$koneksi) {
    die(json_encode(["status" => "error", "pesan" => "Koneksi Database Gagal!"]));
}
?>