<?php
// ===== ADMIN - FORM MAHASISWA =====
include "../includes/header_admin.php";
include "../connection.php";

// Cek mode edit
$is_edit = false;
$nim = $nama = $prodi = $alamat = $nohp = $email = "";
$semester = 1;
$status = "aktif";

if (isset($_GET['nim'])) {
    $is_edit = true;
    $data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='" . $_GET['nim'] . "'"));
    if ($data) {
        $nim = $data['nim'];
        $nama = $data['nama'];
        $prodi = $data['prodi'];
        $semester = $data['semester'];
        $status = $data['status_aktif'];
        $alamat = $data['alamat'];
        $nohp = $data['nohp'];
        $email = $data['email'];
    }
}

// Proses simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $semester = $_POST['semester'];
    $status = $_POST['status'];
    $alamat = $_POST['alamat'];
    $nohp = $_POST['nohp'];
    $email = $_POST['email'];

    if ($_POST['mode'] == 'add') {
        // Tambah baru
        $password = password_hash($PASSWORD_DEFAULT, PASSWORD_DEFAULT);
        $sql = "INSERT INTO mahasiswa (nim, nama, prodi, semester, status_aktif, alamat, nohp, email, password) 
                VALUES ('$nim', '$nama', '$prodi', '$semester', '$status', '$alamat', '$nohp', '$email', '$password')";
        mysqli_query($conn, $sql);
        $_SESSION['pesan'] = "Mahasiswa berhasil ditambahkan!";
    } else {
        // Update
        $sql = "UPDATE mahasiswa SET nama='$nama', prodi='$prodi', semester='$semester', status_aktif='$status', alamat='$alamat', nohp='$nohp', email='$email' WHERE nim='$nim'";
        mysqli_query($conn, $sql);
        $_SESSION['pesan'] = "Data mahasiswa berhasil diupdate!";
    }

    header("Location: mahasiswa.php");
    exit;
}
?>

<h2><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Mahasiswa</h2>

<form method="POST" class="mt-3">
    <input type="hidden" name="mode" value="<?php echo $is_edit ? 'edit' : 'add'; ?>">

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" value="<?php echo $nim; ?>" <?php echo $is_edit ? 'readonly' : 'required'; ?>>
        </div>
        <div class="col-md-6 mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?php echo $nama; ?>" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Program Studi</label>
            <input type="text" name="prodi" class="form-control" value="<?php echo $prodi; ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label>Semester</label>
            <select name="semester" class="form-select">
                <?php for ($i = 1; $i <= 14; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo $semester == $i ? 'selected' : ''; ?>><?php echo $i; ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="aktif" <?php echo $status == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                <option value="tidak_aktif" <?php echo $status == 'tidak_aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
            </select>
        </div>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" value="<?php echo $alamat; ?>">
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>No HP</label>
            <input type="text" name="nohp" class="form-control" value="<?php echo $nohp; ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo $email; ?>">
        </div>
    </div>

    <?php if (!$is_edit): ?>
        <p class="text-muted">Password default: <code><?php echo $PASSWORD_DEFAULT; ?></code></p>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="mahasiswa.php" class="btn btn-secondary">Batal</a>
</form>

<?php include "../includes/footer.php"; ?>