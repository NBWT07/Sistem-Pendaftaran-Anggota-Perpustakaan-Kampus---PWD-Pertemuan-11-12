<?php
// NIM : 2500302054
// Nama : Naufal Basyirul Wafir Thoriq
// Pertemuan 11 dan 12

session_start();

echo $_SESSION['username'];
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/auth.php";

if (!isset($koneksi)) {
    die("Koneksi database belum tersedia.");
}

$sql = "SELECT * FROM anggota";
$result = mysqli_query($koneksi, $sql);

if (!$result) {
    die("Data gagal ditampilkan: " . mysqli_error($koneksi));
}

$jumlah_data = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Anggota Perpustakaan</title>

    <link rel="stylesheet" href="style.css">

    <style>
        /* KOLOM AKSI */
        .aksi {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        /* TOMBOL EDIT */
        a.btn-edit,
        a.btn-edit:visited {
            display: inline-block;
            background-color: #28784f;
            color: white !important;
            text-decoration: none !important;
            padding: 8px 15px;
            border: 1px solid #28784f;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
        }

        a.btn-edit:hover {
            background-color: #245c42;
        }

        /* FORM HAPUS */
        .aksi form {
            width: auto;
            max-width: none;
            margin: 0;
            padding: 0;
            border: none;
            background: none;
        }

        /* TOMBOL HAPUS */
        .btn-hapus {
            background-color: #e53935;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-hapus:hover {
            background-color: #b71c1c;
        }

        /* TABEL RESPONSIF */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        @media screen and (max-width: 600px) {
            table {
                min-width: 900px;
            }
        }
    </style>

</head>

<body>

    <h1>Data Anggota Perpustakaan</h1>

    <p>Jumlah Data: <?php echo $jumlah_data; ?></p>

    <div class="navigasi">
        <a href="form_anggota.php" class="link-navigasi">
            + Tambah Data Anggota
        </a>
        <a href="logout.php" class="link-navigasi">
            Logout
        </a>
    </div>

    <div class="table-responsive">

        <table border="1" cellpadding="8" cellspacing="0">

            <tr>
                <th>No.</th>
                <th>No. Anggota</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Jenis Anggota</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>

            <?php if ($jumlah_data > 0) { ?>

                <?php
                $no = 1;

                while ($baris = mysqli_fetch_assoc($result)) {
                ?>

                    <tr>

                        <td><?php echo $no++; ?></td>

                        <td>
                            <?php echo htmlspecialchars($baris["no_anggota"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($baris["nama_lengkap"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($baris["email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($baris["no_hp"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($baris["jenis_anggota"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($baris["alamat"]); ?>
                        </td>

                        <td>

                            <div class="aksi">

                                <!-- TOMBOL EDIT -->
                                <a
                                    href="edit_anggota.php?id=<?php echo (int) $baris['id']; ?>"
                                    class="btn-edit">
                                    Edit
                                </a>

                                <!-- TOMBOL HAPUS -->
                                <form
                                    action="hapus_anggota.php"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data anggota ini?');">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo (int) $baris['id']; ?>">

                                    <button type="submit" class="btn-hapus">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8" class="empty-data">
                        Belum ada data anggota.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</body>
</html>

<?php
mysqli_close($koneksi);
?>