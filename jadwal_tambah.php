<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['customer_login'])) {
    header("Location: customer_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_SESSION['customer_id'];
    $nama = $_POST['nama'];
    $no_wa = $_POST['no_wa'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $lokasi = $_POST['lokasi'];

    if ($tanggal_selesai < $tanggal_mulai) {
        $error = "Tanggal selesai tidak boleh lebih awal";
    } else {
        $stmt = $koneksi->prepare(
            "INSERT INTO jadwal_rental_customer
            (customer_id, nama, no_wa, tanggal_mulai, tanggal_selesai, lokasi)
            VALUES (?,?,?,?,?,?)"
        );
        $stmt->bind_param("isssss",
            $customer_id,
            $nama,
            $no_wa,
            $tanggal_mulai,
            $tanggal_selesai,
            $lokasi
        );
        $stmt->execute();

        $_SESSION['success'] = "Jadwal rental berhasil dikirim";
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Isi Jadwal Rental</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">
<div class="card-body">
<h4 class="mb-3">Form Jadwal Rental</h4>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
<input class="form-control mb-3" name="nama" placeholder="Nama Lengkap" required>
<input class="form-control mb-3" name="no_wa" placeholder="No WhatsApp" required>
<label>Tanggal Mulai</label>
<input class="form-control mb-3" type="date" name="tanggal_mulai" required>
<label>Tanggal Selesai</label>
<input class="form-control mb-3" type="date" name="tanggal_selesai" required>
<textarea class="form-control mb-3" name="lokasi" placeholder="Lokasi Acara, dan deskripsi paket/tambahan" required></textarea>
<button class="btn btn-success">Simpan Jadwal</button>
</form>

</div>
</div>
</div>

</body>
</html>
