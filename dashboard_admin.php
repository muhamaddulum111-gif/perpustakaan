<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
}

// ambil data
$total_buku = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku"));
$total_anggota = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM anggota"));
$dipinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='dipinjam'"));
$terlambat = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='terlambat'"));

$data = mysqli_query($conn, "SELECT * FROM buku LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>📚</h2>
        <ul>
            <li class="active"><a href="dashboard_admin.php">Dashboard</a></li>
            <li><a href="data_buku.php">Data Buku</a></li>
            <li><a href="data_anggota.php">Data Anggota</a></li>
            <li><a href="data_peminjaman.php">Transaksi</a></li>
            <li><a href="riwayat.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="main">

        <h2>Dashboard Admin</h2>

        <!-- CARD -->
        <div class="cards">
            <div class="card blue">
                <h3 style="color: white;">Total Buku</h3>
                <p style="color: white;"><?php echo $total_buku; ?></p>
            </div>

            <div class="card cyan">
                <h3 style="color: white;">Total Anggota</h3>
                <p style="color: white;"><?php echo $total_anggota; ?></p>
            </div>

            <div class="card purple">
                <h3 style="color: white;">Buku Dipinjam</h3>
                <p style="color: white;"><?php echo $dipinjam; ?></p>
            </div>

            <div class="card orange">
                <h3 style="color: white;">Terlambat</h3>
                <p style="color: white;"><?php echo $terlambat; ?></p>
            </div>
        </div>

        <!-- TABEL -->
        <div class="table-box">
            <h3>Riwayat Peminjaman Terakhir</h3>

            <table>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>

                <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['judul']; ?></td>
                    <td><?php echo $row['penulis']; ?></td>
                    <td><?php echo $row['tahun']; ?></td>
                    <td><?php echo $row['stok']; ?></td>
                    <td>
                        <button class="edit">Edit</button>
                        <button class="hapus">Hapus</button>
                    </td>
                </tr>
                <?php } ?>

            </table>
        </div>

    </div>
</div>

<div class="footer">
    &copy; 2024 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>