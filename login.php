<?php
// ===== LOGIN.PHP =====
include "config.php";
include "connection.php";

$error = "";

// Kalau sudah login, redirect
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: mahasiswa/index.php");
    }
    exit;
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role == 'admin') {
        // Login admin
        $sql = "SELECT * FROM admin WHERE username = '$username'";
        $hasil = mysqli_query($conn, $sql);
        $data = mysqli_fetch_array($hasil);

        if ($data && password_verify($password, $data['password'])) {
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['nama'] = $data['nama_lengkap'];
            $_SESSION['role'] = 'admin';
            header("Location: admin/index.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        // Login mahasiswa
        $sql = "SELECT * FROM mahasiswa WHERE nim = '$username'";
        $hasil = mysqli_query($conn, $sql);
        $data = mysqli_fetch_array($hasil);

        if ($data) {
            if ($data['status_aktif'] == 'tidak_aktif') {
                $error = "Akun tidak aktif!";
            } else if (password_verify($password, $data['password'])) {
                $_SESSION['user_id'] = $data['nim'];
                $_SESSION['nim'] = $data['nim'];
                $_SESSION['nama'] = $data['nama'];
                $_SESSION['role'] = 'mahasiswa';
                header("Location: mahasiswa/index.php");
                exit;
            } else {
                $error = "NIM atau password salah!";
            }
        } else {
            $error = "NIM atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Login - Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Login Sistem Akademik</h4>
                    </div>
                    <div class="card-body">

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label>Login Sebagai</label>
                                <select name="role" class="form-select">
                                    <option value="mahasiswa">Mahasiswa</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>NIM / Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <hr>
                        <small class="text-muted">
                            Admin: admin / admin123<br>
                            Mahasiswa: NIM / mhs123
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>