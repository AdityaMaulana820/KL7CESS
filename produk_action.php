<?php
include 'koneksi.php';

// WAJIB: Pengecekan Session Login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// ----------------------------------------------------
// KONFIGURASI UNGGAH FILE
// ----------------------------------------------------
$target_dir = "uploads/produk/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}
$allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
$max_size = 2097152; // 2MB

// Fungsi untuk mengunggah dan mengelola file foto
function upload_foto($file_array, $target_dir, $allowed_types, $max_size, $old_file = null) {
    global $_SESSION;

    if ($file_array['error'] == UPLOAD_ERR_NO_FILE) {
        return $old_file; 
    }

    $file_name = basename($file_array["name"]);
    $imageFileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $new_file_name = uniqid('prod_', true) . "." . $imageFileType; 
    $target_file = $target_dir . $new_file_name;

    if ($file_array["size"] > $max_size) {
        $_SESSION['message'] = "Gagal: Ukuran file terlalu besar (maks 2MB).";
        return false;
    }

    if (!in_array($imageFileType, $allowed_types)) {
        $_SESSION['message'] = "Gagal: Hanya file JPG, JPEG, PNG, & GIF yang diizinkan.";
        return false;
    }

    if (move_uploaded_file($file_array["tmp_name"], $target_file)) {
        if ($old_file && file_exists($target_dir . $old_file) && $old_file !== $new_file_name) {
             unlink($target_dir . $old_file);
        }
        return $new_file_name;
    } else {
        $_SESSION['message'] = "Gagal: Terjadi error saat mengunggah file. Cek izin folder 'uploads/produk/'.";
        return false;
    }
}
// ----------------------------------------------------


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mode'])) {
    
    $mode = $_POST['mode'];
    $nama_produk = $_POST['nama_produk'];
    $deskripsi = $_POST['deskripsi'];
    $kategori = $_POST['kategori'];
    
    $return_page = "manage_produk.php";
    
    // CREATE (TAMBAH PRODUK BARU)
    if ($mode == 'add') {
        
        $new_foto_name = upload_foto($_FILES['foto_produk'], $target_dir, $allowed_types, $max_size);

        if ($new_foto_name === false) {
             header("Location: " . $return_page);
             exit();
        }

        $stmt = $koneksi->prepare("INSERT INTO produk (nama_produk, deskripsi, kategori, foto_path) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama_produk, $deskripsi, $kategori, $new_foto_name);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Sukses: Produk **" . htmlspecialchars($nama_produk) . "** berhasil ditambahkan.";
        } else {
            $_SESSION['message'] = "Gagal: Gagal menambahkan produk ke database.";
        }
        $stmt->close();
    }
    
    // UPDATE (EDIT PRODUK)
    elseif ($mode == 'edit') {
        $id_produk = $_POST['id_produk'];
        $old_foto_path = $_POST['old_foto_path'];
        $new_foto_name = $old_foto_path; 

        if ($_FILES['foto_produk']['error'] != UPLOAD_ERR_NO_FILE) {
            $uploaded_name = upload_foto($_FILES['foto_produk'], $target_dir, $allowed_types, $max_size, $old_foto_path);
            
            if ($uploaded_name === false) {
                 header("Location: " . $return_page . "?mode=edit&id=" . $id_produk);
                 exit();
            }
            $new_foto_name = $uploaded_name; 
        }
        
        $stmt = $koneksi->prepare("UPDATE produk SET nama_produk = ?, deskripsi = ?, kategori = ?, foto_path = ? WHERE id_produk = ?");
        $stmt->bind_param("ssssi", $nama_produk, $deskripsi, $kategori, $new_foto_name, $id_produk);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Sukses: Produk **" . htmlspecialchars($nama_produk) . "** berhasil diperbarui.";
        } else {
            $_SESSION['message'] = "Gagal: Gagal memperbarui produk di database.";
        }
        $stmt->close();
    }
    
    header("Location: " . $return_page);
    exit();
    
} 
// DELETE (HAPUS PRODUK)
elseif (isset($_GET['mode']) && $_GET['mode'] == 'delete' && isset($_GET['id'])) {
    
    $id_produk = intval($_GET['id']);

    $stmt_select = $koneksi->prepare("SELECT foto_path FROM produk WHERE id_produk = ?");
    $stmt_select->bind_param("i", $id_produk);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    $product = $result->fetch_assoc();
    $stmt_select->close();

    if ($product) {
        $foto_to_delete = $product['foto_path'];

        $stmt_delete = $koneksi->prepare("DELETE FROM produk WHERE id_produk = ?");
        $stmt_delete->bind_param("i", $id_produk);
        
        if ($stmt_delete->execute()) {
            $file_path = $target_dir . $foto_to_delete;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            $_SESSION['message'] = "Sukses: Produk berhasil dihapus.";
        } else {
            $_SESSION['message'] = "Gagal: Gagal menghapus produk dari database.";
        }
        $stmt_delete->close();
    } else {
        $_SESSION['message'] = "Gagal: Produk tidak ditemukan.";
    }

    header("Location: manage_produk.php");
    exit();
}
else {
     header("Location: manage_produk.php");
     exit();
}
?>