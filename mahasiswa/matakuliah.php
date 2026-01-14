<?php
// ===== MAHASISWA - DAFTAR MATA KULIAH =====
include "../includes/header_mahasiswa.php";
include "../connection.php";

$filter = isset($_GET['semester']) ? $_GET['semester'] : '';
?>

<h2>Daftar Mata Kuliah</h2>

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
        <button type="submit" class="btn btn-primary">Filter</button>
    </div>
</form>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $where = $filter ? "WHERE semester = '$filter'" : "";
        $sql = "SELECT * FROM matakuliah $where ORDER BY semester, kode_mk";
        $hasil = mysqli_query($conn, $sql);

        $no = 1;
        while ($mk = mysqli_fetch_array($hasil)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $mk['kode_mk'] . "</td>";
            echo "<td>" . $mk['nama_mk'] . "</td>";
            echo "<td>" . $mk['sks'] . "</td>";
            echo "<td>" . $mk['semester'] . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<?php include "../includes/footer.php"; ?>