<?php
session_start();

// Jika belum login, redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php'; // HARUS MySQLi

// Ambil semua data kue
$sql = "SELECT * FROM kue ORDER BY created_at DESC";
$result = $mysqli->query($sql);

$kue_list = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $kue_list[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Kue</title>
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
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Katalog Kue</h2>
        </div>

        <div class="row">
            <?php if (count($kue_list) > 0): ?>
                <?php foreach ($kue_list as $kue): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="uploads/<?php echo htmlspecialchars($kue['foto']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($kue['nama']); ?>"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($kue['nama']); ?></h5>
                                <p class="card-text">
                                    <strong>Harga:</strong> Rp <?php echo number_format($kue['harga'], 0, ',', '.'); ?><br>
                                    <strong>Stok:</strong> <?php echo $kue['stok']; ?> pcs
                                </p>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="edit_kue.php?id=<?php echo $kue['id']; ?>" 
                                   class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus_kue.php?id=<?php echo $kue['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus kue ini?')">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Belum ada kue dalam katalog. Silakan tambahkan kue baru!
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="row mt-4 mb-5">
            <div class="col-12 text-start">
                <a href="tambah_kue.php" class="btn btn-primary btn-lg">
                    + Tambah Kue
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
