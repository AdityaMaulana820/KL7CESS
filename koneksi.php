<?php
// Pengaturan Koneksi Database untuk MAMP
$host = "localhost";
$user = "root"; // Username default MAMP MySQL
$pass = "root"; // Password default MAMP MySQL
$db   = "cessaudio_db"; // Nama database yang sudah Anda buat sebelumnya

// Membuat koneksi ke database menggunakan MySQLi (disarankan)
$koneksi = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($koneksi->connect_error) {
    // Jika koneksi gagal, hentikan eksekusi dan tampilkan pesan error
    // Pesan ini hanya akan muncul jika setting $host, $user, $pass, atau $db salah
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Mulai session (Sangat penting untuk manajemen Login Admin)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Opsional: Atur zona waktu ke Jakarta
date_default_timezone_set('Asia/Jakarta');
?>