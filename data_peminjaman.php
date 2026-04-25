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
    $query = mysqli_query($conn, "SELECT p.*, a.nama as nama_anggota, b.judul as judul_buku 
        FROM peminjaman p 
        JOIN anggota a ON p.id_anggota = a.id 
        JOIN buku b ON p.id_buku = b.id 
        WHERE a.nama LIKE '%$keyword%' 
        OR b.judul LIKE '%$keyword%' 
        OR p.status LIKE '%$keyword%'");
} else {
    $query = mysqli_query($conn, "SELECT p.*, a.nama as nama_anggota, b.judul as judul_buku 
        FROM peminjaman p 
        JOIN anggota a ON p.id_anggota = a.id 
        JOIN buku b ON p.id_buku = b.id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>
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
            <li class="active"><a href="data_peminjaman.php">Transaksi</a></li>
            <li><a href="riwayat.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main data-buku">

        <div class="header">
            <h2>📚 Data Peminjaman</h2>
        </div>

        <div class="content">

            <!-- TOP BAR -->
            <div class="top-bar">
                <a href="tambah_peminjaman.php" class="btn-tambah">+ Tambah Peminjaman</a>

                <form method="GET">
                    <input type="text" name="cari" placeholder="Cari Peminjaman..." value="<?php echo $keyword; ?>">
                    <button type="submit">🔍</button>
                </form>
            </div>

            <!-- TABEL -->
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>

                <?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['nama_anggota']; ?></td>
                    <td><?php echo $row['judul_buku']; ?></td>
                    <td><?php echo $row['tgl_pinjam']; ?></td>
                    <td><?php echo $row['tgl_kembali']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['denda'] ? "Rp " . number_format($row['denda']) : "-"; ?></td>
                    <td>
                        <a href="edit_peminjaman.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
                        <a href="pengembalian.php?id=<?php echo $row['id']; ?>" class="edit">Kembalikan</a>
                        <a href="hapus_peminjaman.php?id=<?php echo $row['id']; ?>" class="hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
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