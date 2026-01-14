<?php
// ===== HEADER MAHASISWA =====
include_once __DIR__ . '/../config.php';
include_once __DIR__ . '/../auth_check.php';
cek_mahasiswa();
?>
<!DOCTYPE html>
<html>

<head>
    <title><?php echo $APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Sistem Akademik</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="index.php">Dashboard</a>
                <a class="nav-link" href="profil.php">Profil</a>
                <a class="nav-link" href="matakuliah.php">Mata Kuliah</a>
                <a class="nav-link" href="ambil_krs.php">Ambil KRS</a>
                <a class="nav-link" href="krs_saya.php">KRS Saya</a>
            </div>
            <div class="navbar-nav">
                <span class="nav-link text-white">Halo, <?php echo $_SESSION['nama']; ?></span>
                <a class="nav-link" href="../ganti_password.php">Ganti Password</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">