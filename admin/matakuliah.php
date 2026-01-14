<?php
// ===== ADMIN - KELOLA MATA KULIAH =====
include "../includes/header_admin.php";
include "../connection.php";

$pesan = isset($_SESSION['pesan']) ? $_SESSION['pesan'] : '';
unset($_SESSION['pesan']);

// Hapus
if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM krs WHERE kode_mk='$kode'");
    mysqli_query($conn, "DELETE FROM matakuliah WHERE kode_mk='$kode'");
    $_SESSION['pesan'] = "Mata kuliah berhasil dihapus!";
    header("Location: matakuliah.php");
    exit;
}
?>

<div class="d-flex justify-content-between">
    <h2>Kelola Mata Kuliah</h2>
    <a href="matakuliah_form.php" class="btn btn-success">Tambah Mata Kuliah</a>
</div>

<p class="text-muted">Data dikelola via Web Service API: <code>/api/matakuliah.php</code></p>

<?php if ($pesan): ?>
    <div class="alert alert-info"><?php echo $pesan; ?></div>
<?php endif; ?>

<table class="table table-striped mt-3">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM matakuliah ORDER BY semester, kode_mk";
        $hasil = mysqli_query($conn, $sql);

        $no = 1;
        while ($mk = mysqli_fetch_array($hasil)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $mk['kode_mk'] . "</td>";
            echo "<td>" . $mk['nama_mk'] . "</td>";
            echo "<td>" . $mk['sks'] . "</td>";
            echo "<td>" . $mk['semester'] . "</td>";
            echo "<td>";
            echo "<a href='matakuliah_form.php?kode_mk=" . $mk['kode_mk'] . "' class='btn btn-sm btn-warning'>Edit</a> ";
            echo "<a href='matakuliah.php?hapus=" . $mk['kode_mk'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>";
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<?php include "../includes/footer.php"; ?>