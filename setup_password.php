<?php
// Script untuk generate password hash dan update database
// Jalankan file ini di browser: http://localhost/TugasPWD/setup_password.php

include "connection.php";

echo "<h1>Setup Password</h1>";

// Generate hash untuk password mhs123
$password_mhs = 'mhs123';
$hash_mhs = password_hash($password_mhs, PASSWORD_DEFAULT);
echo "<p>Password mahasiswa: <code>$password_mhs</code></p>";
echo "<p>Hash: <code>$hash_mhs</code></p>";

// Generate hash untuk password admin123
$password_admin = 'admin123';
$hash_admin = password_hash($password_admin, PASSWORD_DEFAULT);
echo "<p>Password admin: <code>$password_admin</code></p>";
echo "<p>Hash: <code>$hash_admin</code></p>";

echo "<hr>";

// Update password mahasiswa yang belum punya password atau punya password invalid
$update_mhs = mysqli_query($conn, "UPDATE mahasiswa SET password = '$hash_mhs' WHERE password IS NULL OR password = '' OR password = '\$2y\$10\$YourHashHere'");
echo "<p>Update password mahasiswa: " . mysqli_affected_rows($conn) . " rows affected</p>";

// Update atau insert admin
$cek_admin = mysqli_query($conn, "SELECT * FROM admin WHERE username = 'admin'");
if (mysqli_num_rows($cek_admin) > 0) {
    // Update password admin
    mysqli_query($conn, "UPDATE admin SET password = '$hash_admin' WHERE username = 'admin'");
    echo "<p>Password admin di-update</p>";
} else {
    // Insert admin baru
    mysqli_query($conn, "INSERT INTO admin (username, password, nama_lengkap) VALUES ('admin', '$hash_admin', 'Administrator')");
    echo "<p>Admin baru ditambahkan</p>";
}

echo "<hr>";
echo "<h2>✅ Setup Selesai!</h2>";
echo "<p>Sekarang Anda bisa login dengan:</p>";
echo "<ul>";
echo "<li><b>Admin:</b> username <code>admin</code>, password <code>admin123</code></li>";
echo "<li><b>Mahasiswa:</b> NIM, password <code>mhs123</code></li>";
echo "</ul>";
echo "<p><a href='login.php'>Klik di sini untuk login</a></p>";

mysqli_close($conn);
?>