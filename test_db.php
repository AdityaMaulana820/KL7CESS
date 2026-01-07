<?php
// Pastikan koneksi.php ada di direktori yang sama
include 'koneksi.php';

echo "<h2>Hasil Diagnostik Database</h2>";

// 1. Cek Koneksi (Jika gagal, koneksi.php sudah harus memunculkan error die())
echo "<p>Koneksi ke database 'cessaudio_db' berhasil!</p>";


// 2. Uji Pengambilan Data Admin
$username_uji = 'testadmin'; 
$sql = "SELECT username, password FROM admin WHERE username = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("s", $username_uji);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<p style='color: green; font-weight: bold;'>Status Fetch Data: SUKSES</p>";
    echo "<p>Username ditemukan: " . htmlspecialchars($admin['username']) . "</p>";
    echo "<p>Hash di Database (Panjang): " . htmlspecialchars(substr($admin['password'], 0, 30)) . "...</p>";
    
    // 3. Uji Verifikasi Password
    $password_uji = 'testpass123';
    
    if (password_verify($password_uji, $admin['password'])) {
        echo "<h3 style='color: green;'>VERIFIKASI PASSWORD: BERHASIL!</h3>";
        echo "<p>Ini berarti login Anda seharusnya bekerja.</p>";
    } else {
        echo "<h3 style='color: red;'>VERIFIKASI PASSWORD: GAGAL!</h3>";
        echo "<p>Ini menunjukkan masalah pada hash atau kode `admin_login.php` Anda.</p>";
    }

} else {
    echo "<p style='color: red; font-weight: bold;'>Status Fetch Data: GAGAL (Data testadmin tidak ditemukan)</p>";
}

$stmt->close();
$koneksi->close();
?>