<?php
// ===== CETAK KRS - VERSI SEDERHANA =====
session_start();

// Cek login
if (!isset($_SESSION['nim']) || $_SESSION['role'] != 'mahasiswa') {
    die("Anda harus login sebagai mahasiswa!");
}

include "../connection.php";

$nim = $_SESSION['nim'];
$id_semester = isset($_GET['id_semester']) ? mysqli_real_escape_string($conn, $_GET['id_semester']) : 1;

// Ambil data mahasiswa
$sql_mhs = "SELECT * FROM mahasiswa WHERE nim='$nim'";
$hasil_mhs = mysqli_query($conn, $sql_mhs);
$mhs = mysqli_fetch_array($hasil_mhs);

// Ambil nama semester
$sql_smt = "SELECT nama_semester FROM semester_aktif WHERE id_semester='$id_semester'";
$hasil_smt = mysqli_query($conn, $sql_smt);
$semester = mysqli_fetch_array($hasil_smt);
$nama_semester = $semester ? $semester['nama_semester'] : 'Semester ' . $id_semester;

// Ambil data KRS
$sql = "SELECT m.kode_mk, m.nama_mk, m.sks 
        FROM krs k 
        JOIN matakuliah m ON k.kode_mk = m.kode_mk 
        WHERE k.nim = '$nim' AND k.id_semester = '$id_semester' 
        ORDER BY m.kode_mk";
$hasil = mysqli_query($conn, $sql);

// Hitung total SKS
$total_sks = 0;
$data_krs = array();
while ($row = mysqli_fetch_array($hasil)) {
    $data_krs[] = $row;
    $total_sks += $row['sks'];
}

// Set header untuk download PDF
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
    <title>KRS - <?php echo $nim; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1 {
            text-align: center;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .info {
            margin-bottom: 20px;
        }

        .info table {
            border: none;
        }

        .info td {
            border: none;
            padding: 5px;
        }

        .total {
            font-weight: bold;
            background-color: #f0f0f0;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
        <button onclick="window.close()">❌ Tutup</button>
    </div>

    <h1>KARTU RENCANA STUDI (KRS)</h1>

    <div class="info">
        <table>
            <tr>
                <td width="100">NIM</td>
                <td width="10">:</td>
                <td><?php echo $mhs['nim']; ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td><?php echo $mhs['nama']; ?></td>
            </tr>
            <tr>
                <td>Program Studi</td>
                <td>:</td>
                <td><?php echo $mhs['prodi'] ? $mhs['prodi'] : '-'; ?></td>
            </tr>
            <tr>
                <td>Semester</td>
                <td>:</td>
                <td><?php echo $nama_semester; ?></td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="40">No</th>
                <th width="100">Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th width="60">SKS</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($data_krs) > 0) {
                $no = 1;
                foreach ($data_krs as $row) {
                    echo "<tr>";
                    echo "<td align='center'>" . $no++ . "</td>";
                    echo "<td>" . $row['kode_mk'] . "</td>";
                    echo "<td>" . $row['nama_mk'] . "</td>";
                    echo "<td align='center'>" . $row['sks'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' align='center'>Belum ada mata kuliah yang diambil</td></tr>";
            }
            ?>
            <tr class="total">
                <td colspan="3" align="right">Total SKS:</td>
                <td align="center"><?php echo $total_sks; ?></td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 30px; font-size: 12px; color: #666;">
        Dicetak pada: <?php echo date('d-m-Y H:i:s'); ?>
    </p>
</body>

</html>