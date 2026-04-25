<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
}

// fitur search
$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['cari']);
    $query = mysqli_query($conn, "SELECT * FROM anggota 
        WHERE nama LIKE '%$keyword%' 
        OR alamat LIKE '%$keyword%' 
        OR telepon LIKE '%$keyword%'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM anggota");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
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
            <li class="active"><a href="data_anggota.php">Data Anggota</a></li>
            <li><a href="data_peminjaman.php">Transaksi</a></li>
            <li><a href="riwayat.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main data-buku">

        <div class="header">
            <h2>📚 Data Anggota</h2>
        </div>

        <div class="content">

            <!-- TOP BAR -->
            <div class="top-bar">
                <a href="tambah_anggota.php" class="btn-tambah">+ Tambah Anggota</a>

                <form method="GET">
                    <input type="text" name="cari" placeholder="Cari Anggota..." value="<?php echo $keyword; ?>">
                    <button type="submit">🔍</button>
                </form>
            </div>

            <!-- TABEL -->
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>

                <?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['alamat']; ?></td>
                    <td><?php echo $row['telepon']; ?></td>
                    <td>
                        <a href="edit_anggota.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
                        <a href="hapus_anggota.php?id=<?php echo $row['id']; ?>" class="hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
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