<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php'; 

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    
    
    if (empty($nama) || $harga <= 0 || $stok < 0) {
        $error = 'Semua field harus diisi dengan benar!';
    } elseif (!isset($_FILES['foto']) || $_FILES['foto']['error'] != 0) {
        $error = 'Foto harus diupload!';
    } else {
        
        $foto = $_FILES['foto'];
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
        
        if (!in_array($file_ext, $allowed_ext)) {
            $error = 'Format foto harus JPG, JPEG, PNG, atau GIF!';
        } elseif ($foto['size'] > 5000000) { // 5MB
            $error = 'Ukuran foto maksimal 5MB!';
        } else {
            
            $foto_name = uniqid() . '_' . time() . '.' . $file_ext;
            $foto_path = 'uploads/' . $foto_name;
            
            
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            
            if (move_uploaded_file($foto['tmp_name'], $foto_path)) {

                
                $stmt = $mysqli->prepare("INSERT INTO kue (nama, harga, stok, foto) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("siis", $nama, $harga, $stok, $foto_name);

                if ($stmt->execute()) {
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = 'Gagal menyimpan data ke database!';
                    unlink($foto_path); 
                }

                $stmt->close();

            } else {
                $error = 'Gagal mengupload foto!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kue - Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Toko Kue</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text text-white me-3">
                    Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="mb-4">Tambah Kue Baru</h3>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Kue</label>
                                <input type="file" class="form-control" id="foto" name="foto" 
                                       accept="image/jpeg,image/jpg,image/png,image/gif" required>
                                <small class="text-muted">Format: JPG, JPEG, PNG, GIF (Max 5MB)</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kue</label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       placeholder="Contoh: Kue Coklat" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" id="harga" name="harga" 
                                       placeholder="Contoh: 50000" min="0" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok (pcs)</label>
                                <input type="number" class="form-control" id="stok" name="stok" 
                                       placeholder="Contoh: 10" min="0" required>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
