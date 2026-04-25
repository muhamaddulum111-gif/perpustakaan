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
    $query = mysqli_query($conn, "SELECT * FROM buku 
        WHERE judul LIKE '%$keyword%' 
        OR penulis LIKE '%$keyword%'");
} else {
    $query = mysqli_query($conn, "SELECT * FROM buku");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Tambahan CSS agar gambar tidak terlalu besar di tabel */
        .img-sampul {
            width: 50px;
            height: 70px;
            object-fit: cover;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>📚</h2>
        <ul>
            <li><a href="dashboard_admin.php">Dashboard</a></li>
            <li class="active"><a href="data_buku.php">Data Buku</a></li>
            <li><a href="data_anggota.php">Data Anggota</a></li>
            <li><a href="data_peminjaman.php">Transaksi</a></li>
            <li><a href="riwayat.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main data-buku">

    <div class="header">
        <h2>📚 Data Buku</h2>
    </div>

    <div class="content">

        <!-- TOP BAR -->
        <div class="top-bar">
            <a href="tambah_buku.php" class="btn-tambah">+ Tambah Buku</a>

            <form method="GET">
                <input type="text" name="cari" placeholder="Cari Buku..." value="<?php echo $keyword; ?>">
                <button type="submit">🔍</button>
            </form>
        </div>

        <!-- TABEL -->
        <table>
            <tr>
                <th>No</th>
                <th>Sampul</th> <!-- Tambahkan Judul Kolom -->
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>

            <?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>
                    <!-- Menampilkan Gambar dari folder img -->
                    <?php if(!empty($row['foto_sampul'])): ?>
                        <img src="../img/<?php echo $row['foto_sampul']; ?>" class="img-sampul" alt="Sampul">
                    <?php else: ?>
                        <small>No Image</small>
                    <?php endif; ?>
                </td>
                <td><?php echo $row['judul']; ?></td>
                <td><?php echo $row['penulis']; ?></td>
                <td><?php echo $row['tahun']; ?></td>
                <td><?php echo $row['stok']; ?></td>
                <td>
                    <a href="edit_buku.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
                    <a href="hapus_buku.php?id=<?php echo $row['id']; ?>" class="hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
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
