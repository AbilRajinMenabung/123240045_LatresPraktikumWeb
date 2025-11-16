<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';

$error = '';
$success = '';

// Ambil ID kue dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

// Ambil data kue dari database
$stmt = $mysqli->prepare("SELECT * FROM kue WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$kue = $result->fetch_assoc();

if (!$kue) {
    header("Location: dashboard.php");
    exit();
}

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);

    // Validasi input
    if (empty($nama) || $harga <= 0 || $stok < 0) {
        $error = 'Semua field harus diisi dengan benar!';
    } else {
        $foto_name = $kue['foto']; // default foto lama

        // Jika foto baru diupload
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $foto = $_FILES['foto'];
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            $file_ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

            if (!in_array($file_ext, $allowed_ext)) {
                $error = "Format foto harus JPG, JPEG, PNG, atau GIF!";
            } elseif ($foto['size'] > 5000000) {
                $error = "Ukuran foto maksimal 5MB!";
            } else {
                $foto_name_new = uniqid() . "_" . time() . "." . $file_ext;
                $foto_path = "uploads/" . $foto_name_new;

                if (move_uploaded_file($foto['tmp_name'], $foto_path)) {

                    // Hapus foto lama
                    if (file_exists("uploads/" . $kue['foto'])) {
                        unlink("uploads/" . $kue['foto']);
                    }

                    $foto_name = $foto_name_new;

                } else {
                    $error = "Gagal mengupload foto baru!";
                }
            }
        }

        // Update database jika tidak ada error
        if (empty($error)) {
            $stmt = $mysqli->prepare("UPDATE kue SET nama = ?, harga = ?, stok = ?, foto = ? WHERE id = ?");
            $stmt->bind_param("siisi", $nama, $harga, $stok, $foto_name, $id);

            if ($stmt->execute()) {
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Gagal mengupdate data!";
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
    <title>Edit Kue - Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Toko Kue</a>
        <div class="navbar-nav ms-auto">
            <span class="navbar-text text-white me-3">
                Halo, <?= htmlspecialchars($_SESSION['username']); ?>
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

                    <h3 class="mb-4">Edit Kue</h3>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <!-- Preview Foto Saat Ini -->
                    <div class="text-center mb-3">
                        <img src="uploads/<?= htmlspecialchars($kue['foto']); ?>" 
                             class="img-thumbnail" style="max-width: 200px;">
                    </div>

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Ganti Foto (Opsional)</label>
                            <input type="file" class="form-control" name="foto" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Kue</label>
                            <input type="text" class="form-control" name="nama" 
                                   value="<?= htmlspecialchars($kue['nama']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" name="harga" 
                                   value="<?= $kue['harga']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stok (pcs)</label>
                            <input type="number" class="form-control" name="stok" 
                                   value="<?= $kue['stok']; ?>" required>
                        </div>

                        <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
