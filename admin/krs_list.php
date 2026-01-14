<?php
// ===== ADMIN - DAFTAR KRS =====
include "../includes/header_admin.php";
include "../connection.php";

$filter_nim = isset($_GET['nim']) ? $_GET['nim'] : '';
?>

<h2>Daftar KRS Mahasiswa</h2>

<!-- Filter -->
<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input type="text" name="nim" class="form-control" placeholder="Cari NIM atau Nama..."
            value="<?php echo $filter_nim; ?>">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary">Cari</button>
    </div>
    <div class="col-md-2">
        <a href="krs_list.php" class="btn btn-secondary">Reset</a>
    </div>
</form>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $where = "";
        if ($filter_nim) {
            $where = "WHERE k.nim LIKE '%$filter_nim%' OR k.nama LIKE '%$filter_nim%'";
        }

        $sql = "SELECT k.*, m.nama_mk, m.sks FROM krs k JOIN matakuliah m ON k.kode_mk = m.kode_mk $where ORDER BY k.nim, m.kode_mk";
        $hasil = mysqli_query($conn, $sql);

        $no = 1;
        while ($krs = mysqli_fetch_array($hasil)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $krs['nim'] . "</td>";
            echo "<td>" . $krs['nama'] . "</td>";
            echo "<td>" . $krs['kode_mk'] . "</td>";
            echo "<td>" . $krs['nama_mk'] . "</td>";
            echo "<td>" . $krs['sks'] . "</td>";
            echo "</tr>";
        }

        if ($no == 1) {
            echo "<tr><td colspan='6' class='text-center'>Tidak ada data</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php include "../includes/footer.php"; ?>