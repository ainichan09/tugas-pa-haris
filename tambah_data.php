<?php
session_start();
require_once 'koneksi.php';

// Proteksi Halaman (Gatekeeper)
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan_siswa'])) {
    $nis        = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama_siswa = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
    $kelas      = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $jurusan    = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

    if (empty($nis) || empty($nama_siswa) || empty($kelas) || empty($jurusan)) {
        $pesan = "<p style='color: red;'>Semua kolom wajib diisi!</p>";
    } else {
        // Cek NIS agar tidak terduplikasi
        $cek_nis = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis = '$nis'");
        if (mysqli_num_rows($cek_nis) > 0) {
            $pesan = "<p style='color: red;'>NIS sudah terdaftar dalam sistem!</p>";
        } else {
            $query = "INSERT INTO siswa (nis, nama_siswa, kelas, jurusan) 
                      VALUES ('$nis', '$nama_siswa', '$kelas', '$jurusan')";
            
            if (mysqli_query($koneksi, $query)) {
                $pesan = "<p style='color: green;'>Data siswa berhasil ditambahkan! <a href='tampil_data.php'>Lihat Data</a></p>";
            } else {
                $pesan = "<p style='color: red;'>Gagal menyimpan data: " . mysqli_error($koneksi) . "</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Siswa</title>
</head>
<body>
    <h2>Form Tambah Data Siswa</h2>
    <p>Pengguna Aktif: <strong><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong></p>
    <hr>

    <?= $pesan; ?>

    <form action="" method="POST">
        <div>
            <label>NIS (Nomor Induk Siswa):</label><br>
            <input type="text" name="nis" required>
        </div>
        <br>
        <div>
            <label>Nama Siswa:</label><br>
            <input type="text" name="nama_siswa" required>
        </div>
        <br>
        <div>
            <label>Kelas:</label><br>
            <input type="text" name="kelas" placeholder="Misal: XI RPL 1" required>
        </div>
        <br>
        <div>
            <label>Jurusan:</label><br>
            <input type="text" name="jurusan" placeholder="Misal: Rekayasa Perangkat Lunak" required>
        </div>
        <br>
        <button type="submit" name="simpan_siswa">Simpan Data Siswa</button>
    </form>
    <br>
    <hr>
    <p><a href="tampil_data.php">← Kembali ke Kelola Data Siswa</a> | <a href="dashboard.php">Kembali ke Dashboard</a></p>
</body>
</html>