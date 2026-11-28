<?php
// NIM : 2500302054
// Nama : Naufal Basyirul Wafir Thoriq
// Pertemuan 12

require_once __DIR__ . "/koneksi.php";

// Pastikan data dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_anggota.php");
    exit;
}

// Ambil ID anggota
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<script>
            alert('ID anggota tidak valid!');
            window.location.href = 'data_anggota.php';
          </script>";
    exit;
}

// Periksa apakah data anggota tersedia
$query = "SELECT id FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo "<script>
            alert('Data anggota tidak ditemukan!');
            window.location.href = 'data_anggota.php';
          </script>";
    exit;
}

mysqli_stmt_close($stmt);

// Hapus data anggota
$query = "DELETE FROM anggota WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>
            alert('Data anggota berhasil dihapus!');
            window.location.href = 'data_anggota.php';
          </script>";
} else {
    echo "<script>
            alert('Data anggota gagal dihapus!');
            window.location.href = 'data_anggota.php';
          </script>";
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>
