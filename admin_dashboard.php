<?php
session_start();
include 'koneksi.php';

// CEK LOGIN ADMIN
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Ambil semua jadwal
$query = "SELECT * FROM jadwal_rental_customer ORDER BY tanggal_mulai DESC";
$result = $koneksi->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin - Jadwal Rental</title>
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
body { font-family: Arial; background:#f4f6f8; }
.container { width:90%; margin:40px auto; }
table { width:100%; border-collapse:collapse; background:white; }
th, td { padding:12px; border:1px solid #ddd; }
th { background:#222; color:white; }
.btn {
    padding:6px 12px; border:none; border-radius:4px;
    cursor:pointer; color:white;
}
.acc { background:#28a745; }
.tolak { background:#dc3545; }
.pending { color:#ff9800; font-weight:bold; }
.disetujui { color:#28a745; font-weight:bold; }
.ditolak { color:#dc3545; font-weight:bold; }
</style>
</head>
<body>

<div class="container">
<h2>📅 Dashboard Admin – Jadwal Rental</h2>

<table>
<thead>
<tr>
    <th>Nama</th>
    <th>Tanggal</th>
    <th>Lokasi</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['nama']) ?></td>
    <td>
        <?= date('d M Y', strtotime($row['tanggal_mulai'])) ?>
        s/d
        <?= date('d M Y', strtotime($row['tanggal_selesai'])) ?>
    </td>
    <td><?= htmlspecialchars($row['lokasi']) ?></td>
    <td class="<?= $row['status'] ?>">
        <?= strtoupper($row['status']) ?>
    </td>
    <td>
        <?php if ($row['status'] == 'pending'): ?>
        <a href="admin_proses_jadwal.php?id=<?= $row['id'] ?>&aksi=acc">
            <button class="btn acc">ACC</button>
        </a>
        <a href="admin_proses_jadwal.php?id=<?= $row['id'] ?>&aksi=tolak">
            <button class="btn tolak">Tolak</button>
        </a>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</body>
</html>
