<?php
// ===== ADMIN - FORM MATA KULIAH =====
include "../includes/header_admin.php";
include "../connection.php";

// Cek mode edit
$is_edit = false;
$kode_mk = $nama_mk = "";
$sks = 3;
$semester = 1;

if (isset($_GET['kode_mk'])) {
    $is_edit = true;
    $data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM matakuliah WHERE kode_mk='" . $_GET['kode_mk'] . "'"));
    if ($data) {
        $kode_mk = $data['kode_mk'];
        $nama_mk = $data['nama_mk'];
        $sks = $data['sks'];
        $semester = $data['semester'];
    }
}

// Proses simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_mk = $_POST['kode_mk'];
    $nama_mk = $_POST['nama_mk'];
    $sks = $_POST['sks'];
    $semester = $_POST['semester'];

    if ($_POST['mode'] == 'add') {
        $sql = "INSERT INTO matakuliah (kode_mk, nama_mk, sks, semester) VALUES ('$kode_mk', '$nama_mk', '$sks', '$semester')";
        mysqli_query($conn, $sql);
        $_SESSION['pesan'] = "Mata kuliah berhasil ditambahkan!";
    } else {
        $sql = "UPDATE matakuliah SET nama_mk='$nama_mk', sks='$sks', semester='$semester' WHERE kode_mk='$kode_mk'";
        mysqli_query($conn, $sql);
        $_SESSION['pesan'] = "Mata kuliah berhasil diupdate!";
    }

    header("Location: matakuliah.php");
    exit;
}
?>

<h2><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Mata Kuliah</h2>

<form method="POST" class="mt-3">
    <input type="hidden" name="mode" value="<?php echo $is_edit ? 'edit' : 'add'; ?>">

    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Kode Mata Kuliah</label>
            <input type="text" name="kode_mk" class="form-control" value="<?php echo $kode_mk; ?>" <?php echo $is_edit ? 'readonly' : 'required'; ?>>
        </div>
        <div class="col-md-8 mb-3">
            <label>Nama Mata Kuliah</label>
            <input type="text" name="nama_mk" class="form-control" value="<?php echo $nama_mk; ?>" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>SKS</label>
            <select name="sks" class="form-select">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo $sks == $i ? 'selected' : ''; ?>><?php echo $i; ?> SKS
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Semester</label>
            <select name="semester" class="form-select">
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo $semester == $i ? 'selected' : ''; ?>>Semester
                        <?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="matakuliah.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "../includes/footer.php"; ?>