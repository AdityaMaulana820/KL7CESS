<?php
session_start();

// proteksi login
if (!isset($_SESSION['customer_login'])) {
    header("Location: customer_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Customer</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS SENDIRI -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-dark text-white text-center">
                    <h5>Dashboard Customer</h5>
                </div>
                <div class="card-body text-center">
                    <p class="mb-4">Login customer berhasil</p>

                    <a href="jadwal_tambah.php" class="btn btn-primary">
                        Isi Jadwal Rental
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
