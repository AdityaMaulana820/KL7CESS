<?php
include 'koneksi.php';

/*
  Ambil jadwal rental yang:
  - belum lewat tanggalnya
  - SUDAH disetujui admin
*/
$query_jadwal = "
    SELECT 
        tanggal_mulai,
        tanggal_selesai,
        lokasi
    FROM jadwal_rental_customer
    WHERE tanggal_selesai >= CURDATE()
      AND status = 'disetujui'
    ORDER BY tanggal_mulai ASC
";

$result_jadwal = $koneksi->query($query_jadwal);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Ketersediaan Rental - CESS AUDIO</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<header class="main-header">
    <nav class="primary-nav">
        <div class="nav-links-left">
            <a href="index.php">Home</a>
            <a href="tentangkami.php">Tentang kami</a>
            <a href="galeriproduk.php">Galeri Produk</a>
            <a href="cek_ketersediaan.php">Jadwal Rental</a>
            <a href="admin_login.php" title="Login Admin" class="admin-icon-link">
                <i class="fas fa-user-cog"></i>
            </a>
        </div>

        <div class="logo">
            <h1 class="wave-text">CESS AUDIO</h1>
        </div>
    </nav>
</header>

<section class="about-hero-section" style="height:300px;"></section>

<section class="content-header">
    <div class="nav-icons-left">
        <a href="https://youtube.com/@juragancess2543" target="_blank"><i class="fab fa-youtube"></i></a>
        <a href="https://wa.me/08122503467" target="_blank"><i class="fab fa-whatsapp"></i></a>
        <a href="https://www.instagram.com/jual.mixer.kaliwungu" target="_blank"><i class="fab fa-instagram"></i></a>
    </div>
</section>

<div class="about-content" style="padding-top:50px;">
<div class="container">

<h2>Tanggal yang Sudah Terisi</h2>
<p style="margin-bottom:30px;">
    Berikut adalah periode rental yang sudah dibooking.
    Tanggal di luar periode ini masih tersedia.
</p>

<table class="availability-table"
       style="width:100%; border-collapse:collapse; margin-top:20px;">
<thead>
<tr>
    <th style="border:1px solid #ddd; padding:12px; background:#f0f0f0;">
        Periode Acara
    </th>
    <th style="border:1px solid #ddd; padding:12px; background:#f0f0f0;">
        Lokasi
    </th>
    <th style="border:1px solid #ddd; padding:12px; background:#f0f0f0;">
        Status
    </th>
</tr>
</thead>

<tbody>
<?php if ($result_jadwal && $result_jadwal->num_rows > 0): ?>
    <?php while ($row = $result_jadwal->fetch_assoc()): ?>
        <tr>
            <td style="border:1px solid #ddd; padding:10px;">
                <?php
                $mulai   = date('d F Y', strtotime($row['tanggal_mulai']));
                $selesai = date('d F Y', strtotime($row['tanggal_selesai']));

                echo ($mulai === $selesai)
                    ? $mulai
                    : $mulai . ' s/d ' . $selesai;
                ?>
            </td>

            <td style="border:1px solid #ddd; padding:10px;">
                <?= htmlspecialchars($row['lokasi']) ?>
            </td>

            <td style="border:1px solid #ddd; padding:10px; font-weight:bold; color:#f44336;">
                BOOKED
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="3" style="text-align:center; padding:20px; font-weight:bold;">
            🎉 Belum ada jadwal yang dibooking. Semua tanggal masih tersedia!
        </td>
    </tr>
<?php endif; ?>
</tbody>
</table>

</div>
</div>

</body>
</html>
