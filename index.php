<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CESSAUDIO</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<!-- NOTIFIKASI BERHASIL SIMPAN JADWAL -->
<?php if (isset($_SESSION['success'])): ?>
    <div style="
        background:#d4edda;
        color:#155724;
        padding:12px;
        text-align:center;
        font-weight:bold;
    ">
        <?= $_SESSION['success']; ?>
    </div>
<?php unset($_SESSION['success']); endif; ?>

<header class="main-header">
    <nav class="primary-nav">

        <div class="nav-links-left">
            <a href="index.php">Home</a>
            <a href="tentangkami.php">Tentang Kami</a>
            <a href="galeriproduk.php">Galeri Produk</a>
            <a href="cek_ketersediaan.php">Jadwal Rental</a>

            <!-- LOGIN CUSTOMER -->
            <a href="customer_login.php" title="Login Customer" class="admin-icon-link">
                <i class="fas fa-user"></i>
            </a>

            <!-- LOGIN ADMIN -->
            <a href="admin_login.php" title="Login Admin" class="admin-icon-link">
                <i class="fas fa-user-cog"></i>
            </a>
        </div>

        <div class="logo">
            <h1 class="wave-text">CESS AUDIO</h1>
        </div>

    </nav>
</header>

<section class="hero-section">
    <div class="hero-content"></div>
</section>

<!-- TOMBOL ISI JADWAL RENTAL -->
<section style="text-align:center; margin:40px;">
    <a href="jadwal_tambah.php" style="
        background:#000;
        color:#fff;
        padding:14px 30px;
        text-decoration:none;
        font-weight:bold;
        border-radius:6px;
        display:inline-block;
    ">
        Isi Jadwal Rental
    </a>
</section>

<section class="content-header">
    <div class="nav-icons-left">
        <a href="https://youtube.com/@juragancess2543" target="_blank">
            <i class="fab fa-youtube"></i>
        </a>
        <a href="https://wa.me/08122503467" target="_blank">
            <i class="fab fa-whatsapp"></i>
        </a>
        <a href="https://www.instagram.com/jual.mixer.kaliwungu" target="_blank">
            <i class="fab fa-instagram"></i>
        </a>
    </div>
</section>

<section class="content-header">
    <h2>Tersedia Aksesoris</h2>
    <p>Temukan solusi audio profesional untuk setiap kebutuhan Anda.</p>
</section>

<section class="product-grid">

    <div class="product-card">
        <img src="beranda1 copy.jpeg">
    </div>

    <div class="product-card">
        <img src="ac1.jpeg">
    </div>

    <div class="product-card">
        <img src="ac2.jpeg">
    </div>

    <div class="product-card">
        <img src="ac3.jpeg">
    </div>

    <div class="product-card">
        <img src="ac4.jpeg">
    </div>

    <div class="product-card">
        <img src="ac5.jpeg">
    </div>

    <div class="product-card">
        <img src="ac6.jpeg">
    </div>

    <div class="product-card">
        <img src="ac7.jpeg">
    </div>

</section>

</body>
</html>
