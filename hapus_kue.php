<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php'; // File ini membuat variabel $mysqli

// Ambil ID kue dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

// Ambil data kue dari database
$stmt = $mysqli->prepare("SELECT foto FROM kue WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$kue = $result->fetch_assoc();

if ($kue) {
    // Hapus file foto
    $foto_path = 'uploads/' . $kue['foto'];
    if (file_exists($foto_path)) {
        unlink($foto_path);
    }

    // Hapus data dari database
    $stmt = $mysqli->prepare("DELETE FROM kue WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Tutup statement & koneksi
$stmt->close();
$mysqli->close();

// Redirect ke dashboard
header("Location: dashboard.php");
exit();
?>

