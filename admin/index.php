<?php
// ===== ADMIN - DASHBOARD =====
include "../includes/header_admin.php";
include "../connection.php";

// Hitung statistik
$total_mhs = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM mahasiswa"))['total'];
$total_mk = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM matakuliah"))['total'];
$total_krs = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(DISTINCT nim) as total FROM krs"))['total'];

// Status KRS
$setting = mysqli_fetch_array(mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key='krs_periode'"));
$krs_buka = ($setting && $setting['setting_value'] == 'buka');
?>

<h2>Dashboard Admin</h2>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white text-center p-3">
            <h2><?php echo $total_mhs; ?></h2>
            <p>Mahasiswa</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white text-center p-3">
            <h2><?php echo $total_mk; ?></h2>
            <p>Mata Kuliah</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-center p-3">
            <h2><?php echo $total_krs; ?></h2>
            <p>Mahasiswa KRS</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card <?php echo $krs_buka ? 'bg-success' : 'bg-danger'; ?> text-white text-center p-3">
            <h2><?php echo $krs_buka ? 'BUKA' : 'TUTUP'; ?></h2>
            <p>Periode KRS</p>
        </div>
    </div>
</div>

<h4 class="mt-4">Menu</h4>
<div class="row">
    <div class="col-md-3"><a href="mahasiswa.php" class="btn btn-outline-dark w-100 mb-2">Kelola Mahasiswa</a></div>
    <div class="col-md-3"><a href="matakuliah.php" class="btn btn-outline-dark w-100 mb-2">Kelola Mata Kuliah</a></div>
    <div class="col-md-3"><a href="krs_list.php" class="btn btn-outline-dark w-100 mb-2">Daftar KRS</a></div>
    <div class="col-md-3"><a href="settings.php" class="btn btn-outline-dark w-100 mb-2">Pengaturan</a></div>
</div>

<?php include "../includes/footer.php"; ?>