<?php
include 'koneksi.php';

$passwordBaru = "admin123"; // ganti jika mau
$hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

$stmt = $koneksi->prepare(
    "UPDATE admin SET password = ? WHERE username = ?"
);
$username = "adminfix";
$stmt->bind_param("ss", $hash, $username);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Password berhasil direset<br>";
    echo "Username : adminfix<br>";
    echo "Password : $passwordBaru";
} else {
    echo "Username adminfix tidak ditemukan di database.";
}

$stmt->close();
