<?php
include 'koneksi.php'; // Sertakan file koneksi database dan session

$error_message = '';

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Ambil data admin dari database berdasarkan username
    $stmt = $koneksi->prepare("SELECT id, username, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        
        // 2. Verifikasi password yang diinput dengan password terenkripsi di database
        // Menggunakan password_verify karena kita menggunakan password_hash() saat INSERT
        if (password_verify($password, $admin['password'])) {
            
            // Login Berhasil: Set Session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            
            // Arahkan ke dashboard
            header("Location: dashboard.php");
            exit();

        } else {
            // Password tidak cocok
            $error_message = "Username atau Password salah.";
        }
    } else {
        // Username tidak ditemukan
        $error_message = "Username atau Password salah.";
    }
    $stmt->close();
}
// Jika admin sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin CESSAUDIO</title>
    <style>
        /* CSS Sederhana untuk Form Login */
        body { font-family: sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-form-container { 
            max-width: 400px; 
            padding: 30px; 
            background: #fff; 
            border-radius: 8px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        }
        .login-form-container h2 { text-align: center; margin-bottom: 25px; color: #000; }
        .login-form-container input { 
            width: 100%; 
            padding: 10px; 
            margin-bottom: 15px; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }
        .login-form-container button { 
            width: 100%; 
            padding: 10px; 
            background-color: #000; 
            color: #fff; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-weight: bold; 
            transition: background-color 0.3s;
        }
        .login-form-container button:hover { background-color: #333; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="login-form-container">
        <h2>Login Admin</h2>
        
        <?php if ($error_message): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>
        
        <form method="POST" action="admin_login.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">LOGIN</button>
        </form>
    </div>
</body>
</html>