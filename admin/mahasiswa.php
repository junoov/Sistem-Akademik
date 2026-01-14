<?php
// ===== ADMIN - KELOLA MAHASISWA =====
include "../includes/header_admin.php";
include "../connection.php";

$pesan = isset($_SESSION['pesan']) ? $_SESSION['pesan'] : '';
unset($_SESSION['pesan']);
?>

<div class="d-flex justify-content-between">
    <h2>Kelola Mahasiswa</h2>
    <a href="mahasiswa_form.php" class="btn btn-success">Tambah Mahasiswa</a>
</div>

<?php if ($pesan): ?>
    <div class="alert alert-info mt-2"><?php echo $pesan; ?></div>
<?php endif; ?>

<table class="table table-striped mt-3">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Semester</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM mahasiswa ORDER BY nim";
        $hasil = mysqli_query($conn, $sql);

        $no = 1;
        while ($mhs = mysqli_fetch_array($hasil)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $mhs['nim'] . "</td>";
            echo "<td>" . $mhs['nama'] . "</td>";
            echo "<td>" . ($mhs['prodi'] ? $mhs['prodi'] : '-') . "</td>";
            echo "<td>" . $mhs['semester'] . "</td>";
            echo "<td>" . ($mhs['status_aktif'] == 'aktif' ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Tidak Aktif</span>') . "</td>";
            echo "<td>";
            echo "<a href='mahasiswa_form.php?nim=" . $mhs['nim'] . "' class='btn btn-sm btn-warning'>Edit</a> ";
            echo "<a href='mahasiswa_hapus.php?nim=" . $mhs['nim'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>";
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<?php include "../includes/footer.php"; ?>