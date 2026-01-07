<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    die("SESSION ADMIN TIDAK ADA");
}

if (!isset($_GET['id']) || !isset($_GET['aksi'])) {
    die("PARAMETER TIDAK LENGKAP");
}

$id   = (int) $_GET['id'];
$aksi = $_GET['aksi'];

$status = ($aksi === 'acc') ? 'disetujui' : 'ditolak';

$stmt = $koneksi->prepare(
    "UPDATE jadwal_rental_customer SET status=? WHERE id=?"
);

$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    header("Location: dashboard.php");
    exit;
} else {
    die("GAGAL UPDATE STATUS");
}
