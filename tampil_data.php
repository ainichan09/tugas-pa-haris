<?php
session_start();
require_once 'koneksi.php';

// Proteksi Halaman (Gatekeeper)
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Ambil data seluruh siswa dari database db_sekolah
$query = "SELECT * FROM siswa ORDER BY id_siswa DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Siswa</title>
</head>
<body>
    <h2>Kelola Data Siswa</h2>
    <p>Halo, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong> (<?= htmlspecialchars($_SESSION['role']); ?>)</p>
    <hr>

    <p><a href="tambah_data.php">+ Tambah Data Siswa Baru</a> | <a href="dashboard.php">Kembali ke Dashboard</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Tanggal Input</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nis']); ?></td>
                        <td><?= htmlspecialchars($row['nama_siswa']); ?></td>
                        <td><?= htmlspecialchars($row['kelas']); ?></td>
                        <td><?= htmlspecialchars($row['jurusan']); ?></td>
                        <td><?= $row['created_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data siswa. Silakan tambahkan data baru.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <br>
    <hr>
    <p><a href="logout.php" onclick="return confirm('Yakin ingin keluar?');">Keluar (Logout)</a></p>
</body>
</html>