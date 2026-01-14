<?php
// ===== MAHASISWA - KRS SAYA =====
include "../includes/header_mahasiswa.php";
include "../connection.php";

$nim = $_SESSION['nim'];

// Ambil semester aktif
$sql = "SELECT * FROM semester_aktif WHERE status = 'Aktif' LIMIT 1";
$hasil = mysqli_query($conn, $sql);
$semester = mysqli_fetch_array($hasil);
$id_semester = $semester ? $semester['id_semester'] : 1;
$nama_semester = $semester ? $semester['nama_semester'] : 'Semester 1';

// Ambil data mahasiswa
$mhs = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'"));
?>

<div class="d-flex justify-content-between">
    <h2>KRS Saya</h2>
    <a href="cetak_krs.php?id_semester=<?php echo $id_semester; ?>" class="btn btn-success" target="_blank">Cetak
        PDF</a>
</div>

<p>Semester: <strong><?php echo $nama_semester; ?></strong></p>

<table class="table table-bordered mt-3">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT k.*, m.nama_mk, m.sks FROM krs k JOIN matakuliah m ON k.kode_mk = m.kode_mk WHERE k.nim = '$nim' AND k.id_semester = '$id_semester' ORDER BY m.kode_mk";
        $hasil = mysqli_query($conn, $sql);

        $no = 1;
        $total_sks = 0;
        while ($krs = mysqli_fetch_array($hasil)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $krs['kode_mk'] . "</td>";
            echo "<td>" . $krs['nama_mk'] . "</td>";
            echo "<td>" . $krs['sks'] . "</td>";
            echo "</tr>";
            $total_sks += $krs['sks'];
        }

        if ($no == 1) {
            echo "<tr><td colspan='4' class='text-center'>Belum ada KRS</td></tr>";
        }
        ?>
    </tbody>
    <tfoot class="table-secondary">
        <tr>
            <th colspan="3" class="text-end">Total SKS:</th>
            <th><?php echo $total_sks; ?></th>
        </tr>
    </tfoot>
</table>

<a href="ambil_krs.php" class="btn btn-primary">Tambah Mata Kuliah</a>

<?php include "../includes/footer.php"; ?>