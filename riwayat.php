<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role'])) {
    header("Location: login.html");
}

// ambil data riwayat
$query = mysqli_query($conn, "SELECT * FROM peminjaman");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>📚</h2>
        <ul>
            <li><a href="dashboard_admin.php">Dashboard</a></li>
            <li><a href="data_buku.php">Data Buku</a></li>
            <li><a href="data_anggota.php">Data Anggota</a></li>
            <li><a href="data_peminjaman.php">Transaksi</a></li>
            <li class="active"><a href="riwayat.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

<div class="main">

    <!-- HEADER -->
    <div class="header-riwayat">
        <h3>📚 Riwayat Peminjaman</h3>
        <div style="margin-top: 10px;">
            <button onclick="window.print()" style="background: #28a745; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 14px;">
                🖨️ Print Riwayat
            </button>
        </div>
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

            <?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['judul_buku']; ?></td>
                <td><?php echo $row['tgl_pinjam']; ?></td>
                <td><?php echo $row['tgl_kembali']; ?></td>
                <td>
                    <?php if ($row['status'] == 'dikembalikan') { ?>
                        <span class="status kembali">Dikembalikan</span>
                    <?php } else { ?>
                        <span class="status dipinjam">Dipinjam</span>
                    <?php } ?>
                </td>
                <td>
                    <?php echo $row['denda'] ? "Rp " . number_format($row['denda']) : "-"; ?>
                </td>
            </tr>
            <?php } ?>

        </table>

    </div>

</div>

</div>

<div class="footer">
    &copy; 2026 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>
