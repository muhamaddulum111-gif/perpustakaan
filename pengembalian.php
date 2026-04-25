<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: data_peminjaman.php");
}

// proses pengembalian
if (isset($_POST['kembalikan'])) {
    $denda = mysqli_real_escape_string($conn, $_POST['denda']);
    $status = 'dikembalikan';

    mysqli_query($conn, "UPDATE peminjaman SET 
        status='$status',
        denda='$denda'
        WHERE id='$id'");

    // Tambah stok buku
    mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id='" . $data['id_buku'] . "'");

    echo "<script>
        alert('Buku berhasil dikembalikan!');
        window.location='data_peminjaman.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengembalian Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <div class="form-header">
        <h3>Form Pengembalian Buku</h3>
    </div>

    <div class="form-body">
        <form method="POST">

            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" value="<?php echo $data['judul_buku']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" value="<?php echo $data['tgl_pinjam']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" value="<?php echo $data['tgl_kembali']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Denda (jika ada)</label>
                <input type="number" name="denda" value="0" step="0.01">
            </div>

            <div class="form-action">
                <button type="submit" name="kembalikan" class="btn-simpan">Kembalikan</button>
                <a href="data_peminjaman.php" class="btn-batal">Batal</a>
            </div>

        </form>
    </div>

</div>

</body>
</html>