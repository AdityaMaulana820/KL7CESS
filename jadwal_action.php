<?php
session_start();
include 'koneksi.php';

// WAJIB: Pengecekan Session Login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$mode = isset($_POST['mode']) ? $_POST['mode'] : (isset($_GET['mode']) ? $_GET['mode'] : '');
$redirect_url = 'jadwal.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_penyewa = $_POST['nama_penyewa'];
    $tanggal_booking = $_POST['tanggal_booking'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $keterangan = $_POST['keterangan'];

    if ($mode == 'add') {
        // --- PROSES TAMBAH (CREATE) ---
        $stmt = $koneksi->prepare("INSERT INTO jadwal_rental (nama_penyewa, tanggal_booking, tanggal_mulai, tanggal_selesai, keterangan) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nama_penyewa, $tanggal_booking, $tanggal_mulai, $tanggal_selesai, $keterangan);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Sukses: Jadwal rental untuk $nama_penyewa berhasil ditambahkan.";
        } else {
            $_SESSION['message'] = "Gagal: Gagal menambahkan jadwal. Error: " . $stmt->error;
        }
        $stmt->close();

    } elseif ($mode == 'edit') {
        // --- PROSES EDIT (UPDATE) ---
        $id_jadwal = $_POST['id_jadwal'];
        
        $stmt = $koneksi->prepare("UPDATE jadwal_rental SET nama_penyewa = ?, tanggal_booking = ?, tanggal_mulai = ?, tanggal_selesai = ?, keterangan = ? WHERE id_jadwal = ?");
        $stmt->bind_param("sssssi", $nama_penyewa, $tanggal_booking, $tanggal_mulai, $tanggal_selesai, $keterangan, $id_jadwal);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Sukses: Jadwal rental untuk $nama_penyewa berhasil diperbarui.";
        } else {
            $_SESSION['message'] = "Gagal: Gagal memperbarui jadwal. Error: " . $stmt->error;
        }
        $stmt->close();
    }
    
} elseif ($mode == 'delete' && isset($_GET['id'])) {
    // --- PROSES HAPUS (DELETE) ---
    $id_jadwal = intval($_GET['id']);
    
    $stmt = $koneksi->prepare("DELETE FROM jadwal_rental WHERE id_jadwal = ?");
    $stmt->bind_param("i", $id_jadwal);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Sukses: Jadwal ID $id_jadwal berhasil dihapus.";
    } else {
        $_SESSION['message'] = "Gagal: Gagal menghapus jadwal. Error: " . $stmt->error;
    }
    $stmt->close();
}

header("Location: " . $redirect_url);
exit();
?>