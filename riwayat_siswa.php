<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.html");
}

$id_anggota = $_SESSION['id_anggota'];

// ambil data riwayat peminjaman siswa
$query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota='$id_anggota'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Peminjaman Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>📚</h2>
        <ul>
            <li><a href="dashboard_siswa.php">Dashboard</a></li>
            <li><a href="daftar_buku_siswa.php">Lihat Buku</a></li>
            <li><a href="buku_dipinjam_siswa.php">Buku Saya</a></li>
            <li class="active"><a href="riwayat_siswa.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main">

        <!-- HEADER -->
        <div class="header-riwayat">
            <h3>📚 Riwayat Peminjaman Lengkap</h3>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <table>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
                <?php 
                if (mysqli_num_rows($query) > 0) {
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)) { 
                        $status_class = ($row['status'] == 'dipinjam') ? 'dipinjam' : (($row['status'] == 'dikembalikan') ? 'kembali' : 'terlambat');
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['judul_buku']; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($row['tgl_pinjam'])); ?></td>
                    <td><?php echo date('d-m-Y', strtotime($row['tgl_kembali'])); ?></td>
                    <td><span class="status <?php echo $status_class; ?>"><?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?></span></td>
                    <td>
                        <?php 
                        if ($row['denda'] > 0) {
                            echo '<span style="color: #dc3545; font-weight: bold;">Rp ' . number_format($row['denda'], 0, ',', '.') . '</span>';
                        } else {
                            echo 'Rp 0';
                        }
                        ?>
                    </td>
                </tr>
                <?php } 
                } else {
                    echo '<tr><td colspan="6" style="text-align: center; color: #999;">Belum ada riwayat peminjaman</td></tr>';
                }
                ?>
            </table>

        </div>
    </div>
</div>

<div class="footer">
    &copy; 2026 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>

