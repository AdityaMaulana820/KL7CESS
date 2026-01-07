<?php
include 'koneksi.php';

// WAJIB: Pengecekan Session Login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Query untuk mengambil semua data produk dari database
$query_produk = "SELECT * FROM produk ORDER BY kategori, nama_produk ASC";
$result_produk = $koneksi->query($query_produk);

$action_title = 'Tambah Produk Baru'; // Default title
$mode = 'add'; // Default mode
$product_data = ['id_produk' => '', 'nama_produk' => '', 'deskripsi' => '', 'kategori' => '', 'foto_path' => ''];

// Cek jika ada mode Edit (mengambil data produk tertentu)
if (isset($_GET['mode']) && $_GET['mode'] == 'edit' && isset($_GET['id'])) {
    $id_produk = intval($_GET['id']);
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id_produk);
    $stmt->execute();
    $edit_result = $stmt->get_result();
    
    if ($edit_result->num_rows == 1) {
        $product_data = $edit_result->fetch_assoc();
        $action_title = 'Edit Produk: ' . htmlspecialchars($product_data['nama_produk']);
        $mode = 'edit';
    } else {
        header("Location: manage_produk.php");
        exit();
    }
    $stmt->close();
}

// Pesan Sukses/Error dari proses produk_action.php
$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
unset($_SESSION['message']); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin</title>
    <link rel="stylesheet" href="admin_style.css"> 
</head>
<body>
    <div class="admin-container">
        <h1>Manajemen Produk</h1>
        
        <div class="admin-nav-links">
            <a href="index.php" target="_blank">Lihat Website (Home)</a> 
            | 
            <a href="dashboard.php">Kembali ke Dashboard</a> 
            | 
            <a href="admin_logout.php">Logout</a>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'Gagal') !== false ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="form-section">
            <h3><?php echo $action_title; ?></h3>
            
            <form action="produk_action.php" method="POST" enctype="multipart/form-data">
                
                <input type="hidden" name="mode" value="<?php echo $mode; ?>">
                <?php if ($mode == 'edit'): ?>
                    <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($product_data['id_produk']); ?>">
                    <input type="hidden" name="old_foto_path" value="<?php echo htmlspecialchars($product_data['foto_path']); ?>"> 
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama_produk">Nama Produk:</label>
                    <input type="text" id="nama_produk" name="nama_produk" value="<?php echo htmlspecialchars($product_data['nama_produk']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="kategori">Kategori:</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="MIXER" <?php if ($product_data['kategori'] == 'MIXER') echo 'selected'; ?>>MIXER</option>
                        <option value="POWER AMPLIFIER" <?php if ($product_data['kategori'] == 'POWER AMPLIFIER') echo 'selected'; ?>>POWER AMPLIFIER</option>
                        <option value="AKSESORIS" <?php if ($product_data['kategori'] == 'AKSESORIS') echo 'selected'; ?>>AKSESORIS</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required><?php echo htmlspecialchars($product_data['deskripsi']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="foto_produk">Foto Produk (JPG/PNG maks. 2MB):</label>
                    <input type="file" id="foto_produk" name="foto_produk" <?php echo ($mode == 'add' ? 'required' : ''); ?>>
                    <?php if ($mode == 'edit' && $product_data['foto_path']): ?>
                        <p style="margin-top: 5px; font-size: 12px;">Foto saat ini: **<?php echo htmlspecialchars($product_data['foto_path']); ?>** (Abaikan jika tidak ingin diganti)</p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary"><?php echo ($mode == 'add' ? 'TAMBAH PRODUK' : 'SIMPAN PERUBAHAN'); ?></button>
                <?php if ($mode == 'edit'): ?>
                    <a href="manage_produk.php" class="btn btn-cancel">BATAL</a>
                <?php endif; ?>
            </form>
        </div>

        <hr>

        <div class="list-section">
            <h3>Daftar Semua Produk (<?php echo $result_produk->num_rows; ?> Item)</h3>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result_produk->num_rows > 0):
                        while($row = $result_produk->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $row['id_produk']; ?></td>
                        <td>
                            <img src="uploads/produk/<?php echo htmlspecialchars($row['foto_path']); ?>" alt="<?php echo htmlspecialchars($row['nama_produk']); ?>">
                        </td>
                        <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                        <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                        <td><?php echo substr(htmlspecialchars($row['deskripsi']), 0, 50) . '...'; ?></td>
                        <td class="action-btns">
                            <a href="manage_produk.php?mode=edit&id=<?php echo $row['id_produk']; ?>" class="btn btn-edit">Edit</a>
                            <a href="produk_action.php?mode=delete&id=<?php echo $row['id_produk']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus produk ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">Belum ada produk yang ditambahkan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>