<?php
include 'koneksi.php'; // Hubungkan ke database

// Fungsi untuk mengambil dan menampilkan produk berdasarkan kategori
function display_products($koneksi, $kategori) {
    // Ambil data produk berdasarkan kategori
    $sql = "SELECT * FROM produk WHERE kategori = ? ORDER BY nama_produk ASC";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("s", $kategori);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // Path default untuk foto produk adalah di folder uploads/produk/
            $img_src = "uploads/produk/" . $row['foto_path']; 
            ?>
            <div class="gallery-item">
                <div class="gallery-image">
                    <img src="<?php echo htmlspecialchars($img_src); ?>" alt="<?php echo htmlspecialchars($row['nama_produk']); ?>">
                </div>
                <h3><?php echo htmlspecialchars($row['nama_produk']); ?></h3>
                <p><?php echo htmlspecialchars($row['deskripsi']); ?></p>
            </div>
            <?php
        }
    } else {
        echo "<p style='grid-column: 1 / -1; text-align: center; padding: 20px;'>Belum ada produk untuk kategori **" . htmlspecialchars($kategori) . "**.</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Produk - CESSAUDIO</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
                <h1 class="wave-text"> CESS AUDIO</h1>
            </div>

            
        </nav>
    </header>

    <section class="gallery-header">
        <h2>TERSEDIA BERBAGAI PERALATAN & AKSESORIS SOUND SYSTEM</h2>
        <p>Temukan Produk Untuk Kebutuhan Audio Anda</p>
        <p>Rental Sound System Hubungi no kami di Tentang Kami/Logo WhatsApp</p>
    </section>


    <section class="content-header">
        <div class="nav-icons-left">
                    <a href="https://youtube.com/@juragancess2543?si=4NVFGvQrbHSSoYhw" target="_blank"><i class="fab fa-youtube"></i></a>
                    <a href="https://wa.me/08122503467" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://www.instagram.com/jual.mixer.kaliwungu?igsh=MWluYTlxdjZ1a2c4ZA==" target="_blank"><i class="fab fa-instagram"></i></a>
                </div>
    </section>

    <section class="content-header">
        <h2>MIXER</h2>
    </section>

    <section class="gallery-grid">
        <?php display_products($koneksi, 'MIXER'); ?>
    </section>
    
    <hr> 
    
    <section class="content-header">
        <h2>POWER AMPLIFIER</h2>
    </section>

    <section class="gallery-grid">
        <?php display_products($koneksi, 'POWER AMPLIFIER'); ?>
    </section>

    <section class="content-header">
        <h2>AKSESORIS</h2>
    </section>

    <section class="gallery-grid">
        <?php display_products($koneksi, 'AKSESORIS'); ?>
    </section>


    <footer class="footer">
        <p>© 2025 CESSAUDIO. Semua Hak Dilindungi.</p>
    </footer>

</body>
</html>