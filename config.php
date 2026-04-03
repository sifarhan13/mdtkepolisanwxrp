<?php
// config.php - Sesuaikan dengan database SAMP kamu
$host = "103.253.244.133";
$user = "u32_ts2sT9A0zv"; // Username database
$pass = "w+3Rh1xTQmmdD7ZMwpXK@FX.";     // Password database
$db   = "s32_wexianorepe"; // Nama database SAMP kamu

$conn = new mysqli($host, $user, $pass, $db);

// Cek Koneksi
if ($conn->connect_error) {
    die(json_encode(["error" => "Koneksi Database Gagal: " . $conn->connect_error]));
}
?>