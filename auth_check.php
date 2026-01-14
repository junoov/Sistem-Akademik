<?php
// ===== AUTH_CHECK.PHP =====
// Fungsi-fungsi untuk cek login

include_once __DIR__ . '/config.php';

// Cek apakah sudah login
function cek_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: /TugasPWD/login.php");
        exit;
    }
}

// Cek apakah admin
function cek_admin()
{
    cek_login();
    if ($_SESSION['role'] != 'admin') {
        header("Location: /TugasPWD/login.php");
        exit;
    }
}

// Cek apakah mahasiswa
function cek_mahasiswa()
{
    cek_login();
    if ($_SESSION['role'] != 'mahasiswa') {
        header("Location: /TugasPWD/login.php");
        exit;
    }
}
?>