<?php
// ===== MAHASISWA - PROFIL =====
include "../includes/header_mahasiswa.php";
include "../connection.php";

$nim = $_SESSION['nim'];
$sql = "SELECT * FROM mahasiswa WHERE nim = '$nim'";
$hasil = mysqli_query($conn, $sql);
$mhs = mysqli_fetch_array($hasil);
?>

<h2>Profil Saya</h2>

<table class="table mt-3">
    <tr>
        <th>NIM</th>
        <td><?php echo $mhs['nim']; ?></td>
    </tr>
    <tr>
        <th>Nama</th>
        <td><?php echo $mhs['nama']; ?></td>
    </tr>
    <tr>
        <th>Program Studi</th>
        <td><?php echo $mhs['prodi'] ? $mhs['prodi'] : '-'; ?></td>
    </tr>
    <tr>
        <th>Semester</th>
        <td><?php echo $mhs['semester']; ?></td>
    </tr>
    <tr>
        <th>Alamat</th>
        <td><?php echo $mhs['alamat'] ? $mhs['alamat'] : '-'; ?></td>
    </tr>
    <tr>
        <th>No HP</th>
        <td><?php echo $mhs['nohp'] ? $mhs['nohp'] : '-'; ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?php echo $mhs['email'] ? $mhs['email'] : '-'; ?></td>
    </tr>
    <tr>
        <th>Status</th>
        <td><?php echo $mhs['status_aktif']; ?></td>
    </tr>
</table>

<a href="index.php" class="btn btn-secondary">Kembali</a>

<?php include "../includes/footer.php"; ?>