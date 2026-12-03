<?php
// JALANKAN SEKALI SAJA lewat browser, lalu HAPUS file ini!
require_once __DIR__ . "/koneksi.php";

$username = "admin";
$password = "admin123"; // Ganti dengan password yang diinginkan
$nama_lengkap = "Administrator"; // Ganti dengan nama lengkap yang diinginkan

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    echo "User " . htmlspecialchars($username) . " berhasil dibuat";
 } else {
    echo "Gagal" . htmlspecialchars(mysqli_stmt_error($stmt));
 }