<?php
// ===== MAHASISWA - AMBIL KRS =====
include "../includes/header_mahasiswa.php";
include "../connection.php";

$nim = $_SESSION['nim'];
$pesan = "";

// Ambil semester aktif
$sql = "SELECT * FROM semester_aktif WHERE status = 'Aktif' LIMIT 1";
$hasil = mysqli_query($conn, $sql);
$semester = mysqli_fetch_array($hasil);
$id_semester = $semester ? $semester['id_semester'] : 1;

// Cek periode KRS
$sql2 = "SELECT setting_value FROM settings WHERE setting_key = 'krs_periode'";
$hasil2 = mysqli_query($conn, $sql2);
$setting = mysqli_fetch_array($hasil2);
$krs_buka = ($setting && $setting['setting_value'] == 'buka');

// Hitung SKS yang sudah diambil
$sql3 = "SELECT SUM(m.sks) as total FROM krs k JOIN matakuliah m ON k.kode_mk = m.kode_mk WHERE k.nim = '$nim' AND k.id_semester = '$id_semester'";
$hasil3 = mysqli_query($conn, $sql3);
$sks_data = mysqli_fetch_array($hasil3);
$sks_diambil = $sks_data['total'] ? $sks_data['total'] : 0;

// Ambil mata kuliah yang sudah diambil
$krs_sudah = array();
$sql4 = "SELECT kode_mk FROM krs WHERE nim = '$nim' AND id_semester = '$id_semester'";
$hasil4 = mysqli_query($conn, $sql4);
while ($row = mysqli_fetch_array($hasil4)) {
    $krs_sudah[] = $row['kode_mk'];
}

// Proses simpan KRS
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $krs_buka) {
    if (isset($_POST['kode_mk'])) {
        $nama_mhs = mysqli_fetch_array(mysqli_query($conn, "SELECT nama FROM mahasiswa WHERE nim='$nim'"))['nama'];
        $berhasil = 0;

        foreach ($_POST['kode_mk'] as $kode_mk) {
            // Cek apakah sudah ada
            $cek = mysqli_query($conn, "SELECT * FROM krs WHERE nim='$nim' AND kode_mk='$kode_mk' AND id_semester='$id_semester'");
            if (mysqli_num_rows($cek) == 0) {
                mysqli_query($conn, "INSERT INTO krs (nim, nama, kode_mk, id_semester) VALUES ('$nim', '$nama_mhs', '$kode_mk', '$id_semester')");
                $berhasil++;
            }
        }

        $pesan = "Berhasil menyimpan $berhasil mata kuliah!";

        // Refresh data
        header("Location: krs_saya.php");
        exit;
    }
}

$filter = isset($_GET['semester']) ? $_GET['semester'] : '';
?>

<h2>Ambil KRS</h2>

<?php if (!$krs_buka): ?>
    <div class="alert alert-danger">Periode KRS sedang TUTUP!</div>
<?php else: ?>

    <?php if ($pesan): ?>
        <div class="alert alert-success"><?php echo $pesan; ?></div>
    <?php endif; ?>

    <div class="alert alert-info">
        SKS Diambil: <strong><?php echo $sks_diambil; ?></strong> / <?php echo $MAX_SKS; ?>
    </div>

    <!-- Filter -->
    <form method="GET" class="row mb-3">
        <div class="col-md-3">
            <select name="semester" class="form-select">
                <option value="">Semua Semester</option>
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo $filter == $i ? 'selected' : ''; ?>>Semester <?php echo $i; ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary">Filter</button>
        </div>
    </form>

    <form method="POST">
        <table class="table table-hover">
            <thead class="table-primary">
                <tr>
                    <th>Pilih</th>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Semester</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $where = $filter ? "WHERE semester = '$filter'" : "";
                $sql = "SELECT * FROM matakuliah $where ORDER BY semester, kode_mk";
                $hasil = mysqli_query($conn, $sql);

                while ($mk = mysqli_fetch_array($hasil)) {
                    $sudah = in_array($mk['kode_mk'], $krs_sudah);
                    echo "<tr class='" . ($sudah ? 'table-secondary' : '') . "'>";

                    if ($sudah) {
                        echo "<td><input type='checkbox' disabled checked></td>";
                    } else {
                        echo "<td><input type='checkbox' name='kode_mk[]' value='" . $mk['kode_mk'] . "'></td>";
                    }

                    echo "<td>" . $mk['kode_mk'] . "</td>";
                    echo "<td>" . $mk['nama_mk'] . "</td>";
                    echo "<td>" . $mk['sks'] . "</td>";
                    echo "<td>" . $mk['semester'] . "</td>";
                    echo "<td>" . ($sudah ? '<span class="badge bg-success">Sudah Diambil</span>' : '<span class="badge bg-warning">Tersedia</span>') . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <button type="submit" class="btn btn-success btn-lg">Simpan KRS</button>
    </form>

<?php endif; ?>

<?php include "../includes/footer.php"; ?>