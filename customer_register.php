<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $no_hp    = $_POST['no_hp'];

    $stmt = $koneksi->prepare(
        "INSERT INTO customers (nama, email, password, no_hp)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $nama, $email, $password, $no_hp);
    $stmt->execute();

    header("Location: customer_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Customer - CESS AUDIO</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .register-box {
            background: #fff;
            padding: 30px;
            width: 360px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #000;
        }

        .register-box input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .register-box button {
            width: 100%;
            padding: 10px;
            background: #000;
            color: #fff;
            border: none;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }

        .register-box button:hover {
            background: #333;
        }

        .register-box .login-link {
            text-align: center;
            margin-top: 15px;
        }

        .register-box .login-link a {
            color: #000;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Register Customer</h2>

    <form method="POST">
        <input name="nama" placeholder="Nama Lengkap" required>
        <input name="email" type="email" placeholder="Email" required>
        <input name="password" type="password" placeholder="Password" required>
        <input name="no_hp" placeholder="No WhatsApp" required>
        <button type="submit">DAFTAR</button>
    </form>

    <div class="login-link">
        Sudah punya akun?  
        <a href="customer_login.php">Login</a>
    </div>
</div>

</body>
</html>
