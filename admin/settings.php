<?php
// ===== ADMIN - PENGATURAN =====
include "../includes/header_admin.php";
include "../connection.php";

$pesan = "";

// Proses simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $krs_periode = $_POST['krs_periode'];
    $max_sks = $_POST['max_sks'];

    mysqli_query($conn, "UPDATE settings SET setting_value='$krs_periode' WHERE setting_key='krs_periode'");
    mysqli_query($conn, "UPDATE settings SET setting_value='$max_sks' WHERE setting_key='max_sks'");

    $pesan = "Pengaturan berhasil disimpan!";
}

// Ambil setting
$krs = mysqli_fetch_array(mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key='krs_periode'"));
$sks = mysqli_fetch_array(mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key='max_sks'"));

$krs_value = $krs ? $krs['setting_value'] : 'buka';
$sks_value = $sks ? $sks['setting_value'] : '24';
?>

<h2>Pengaturan Sistem</h2>

<?php if ($pesan): ?>
    <div class="alert alert-success"><?php echo $pesan; ?></div>
<?php endif; ?>

<form method="POST" class="mt-3">
    <div class="card mb-4">
        <div class="card-header">Periode KRS</div>
        <div class="card-body">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="krs_periode" value="buka" <?php echo $krs_value == 'buka' ? 'checked' : ''; ?>>
                <label class="form-check-label">BUKA - Mahasiswa bisa mengambil KRS</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="krs_periode" value="tutup" <?php echo $krs_value == 'tutup' ? 'checked' : ''; ?>>
                <label class="form-check-label">TUTUP - Mahasiswa tidak bisa mengambil KRS</label>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Batas SKS</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <input type="number" name="max_sks" class="form-control" value="<?php echo $sks_value; ?>" min="1"
                        max="30">
                </div>
                <div class="col-md-8">
                    <p class="text-muted mt-2">Maksimal SKS yang bisa diambil per semester</p>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-lg">Simpan Pengaturan</button>
</form>

<?php include "../includes/footer.php"; ?>