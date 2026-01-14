<?php
// ===== GANTI PASSWORD =====
include "config.php";
include "connection.php";
include "auth_check.php";

cek_login();

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];

    // Ambil password dari database
    if ($_SESSION['role'] == 'admin') {
        $sql = "SELECT password FROM admin WHERE id = '" . $_SESSION['user_id'] . "'";
    } else {
        $sql = "SELECT password FROM mahasiswa WHERE nim = '" . $_SESSION['nim'] . "'";
    }

    $hasil = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($hasil);

    // Cek password lama
    if (password_verify($password_lama, $data['password'])) {
        $hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);

        // Update password
        if ($_SESSION['role'] == 'admin') {
            mysqli_query($conn, "UPDATE admin SET password='$hash_baru' WHERE id='" . $_SESSION['user_id'] . "'");
        } else {
            mysqli_query($conn, "UPDATE mahasiswa SET password='$hash_baru' WHERE nim='" . $_SESSION['nim'] . "'");
        }

        $pesan = "Password berhasil diubah!";
    } else {
        $pesan = "Password lama salah!";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Ganti Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Ganti Password</h2>

        <?php if ($pesan): ?>
            <div class="alert alert-info"><?php echo $pesan; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Password Lama</label>
                <input type="password" name="password_lama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password" name="password_baru" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?php echo $_SESSION['role'] == 'admin' ? 'admin/index.php' : 'mahasiswa/index.php'; ?>"
                class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>