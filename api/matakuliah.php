<?php
// ===== API MATA KULIAH =====
header('Content-Type: application/json');
include "../connection.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Ambil data
        if (isset($_GET['kode_mk'])) {
            $kode = $_GET['kode_mk'];
            $hasil = mysqli_query($conn, "SELECT * FROM matakuliah WHERE kode_mk='$kode'");
            $data = mysqli_fetch_assoc($hasil);
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            $hasil = mysqli_query($conn, "SELECT * FROM matakuliah ORDER BY semester, kode_mk");
            $data = [];
            while ($row = mysqli_fetch_assoc($hasil)) {
                $data[] = $row;
            }
            echo json_encode(['status' => 'success', 'count' => count($data), 'data' => $data]);
        }
        break;

    case 'POST':
        // Tambah data
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input)
            $input = $_POST;

        $kode = $input['kode_mk'];
        $nama = $input['nama_mk'];
        $sks = $input['sks'];
        $semester = $input['semester'];

        mysqli_query($conn, "INSERT INTO matakuliah (kode_mk, nama_mk, sks, semester) VALUES ('$kode', '$nama', '$sks', '$semester')");
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil ditambahkan']);
        break;

    case 'PUT':
        // Update data
        $input = json_decode(file_get_contents('php://input'), true);

        $kode = $input['kode_mk'];
        $nama = $input['nama_mk'];
        $sks = $input['sks'];
        $semester = $input['semester'];

        mysqli_query($conn, "UPDATE matakuliah SET nama_mk='$nama', sks='$sks', semester='$semester' WHERE kode_mk='$kode'");
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil diupdate']);
        break;

    case 'DELETE':
        // Hapus data
        $kode = $_GET['kode_mk'];
        mysqli_query($conn, "DELETE FROM krs WHERE kode_mk='$kode'");
        mysqli_query($conn, "DELETE FROM matakuliah WHERE kode_mk='$kode'");
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus']);
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Method tidak diizinkan']);
}
?>