<?php
include 'koneksi.php';

// Pengecekan Session Login - Jika admin belum login, kembalikan ke halaman login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Jika sudah login, ambil username dari session
$username_admin = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CESSAUDIO</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .admin-container { padding: 50px; max-width: 800px; margin: 50px auto; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .admin-container h2 { text-align: center; color: #333; margin-bottom: 30px; }
        .btn-menu { display: block; width: 100%; padding: 15px; margin-bottom: 15px; background-color: #000; color: #fff; text-align: center; border-radius: 5px; font-weight: bold; text-decoration: none; transition: background-color 0.3s; }
        .btn-menu:hover { background-color: #333; }
        .logout-link { display: block; text-align: center; margin-top: 30px; color: #cc0000; text-decoration: none; }
    </style>
</head>
<body>
    <div class="admin-container">
        <h2>Selamat Datang, Admin (<?php echo htmlspecialchars($username_admin); ?>)</h2>
        <p>Ini adalah Panel Admin Anda. Pilih menu di bawah untuk mengelola data website.</p>

        <p>
    <a href="manage_produk.php">Kelola Produk</a> | 
    <a href="jadwal.php">Kelola Jadwal Rental</a> | <a href="admin_logout.php">Logout</a>
</p>
    </div>
</body>
</html>