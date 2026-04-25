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

// proses update
if (isset($_POST['update'])) {
    $id_anggota = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $tgl_pinjam = mysqli_real_escape_string($conn, $_POST['tgl_pinjam']);
    $tgl_kembali = mysqli_real_escape_string($conn, $_POST['tgl_kembali']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $denda = mysqli_real_escape_string($conn, $_POST['denda']);

    // Ambil judul buku
    $buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT judul FROM buku WHERE id='$id_buku'"));
    $judul_buku = $buku['judul'];

    mysqli_query($conn, "UPDATE peminjaman SET 
        id_anggota='$id_anggota',
        id_buku='$id_buku',
        judul_buku='$judul_buku',
        tgl_pinjam='$tgl_pinjam',
        tgl_kembali='$tgl_kembali',
        status='$status',
        denda='$denda'
        WHERE id='$id'");

    echo "<script>
        alert('Data berhasil diupdate!');
        window.location='data_peminjaman.php';
    </script>";
}

// Ambil data anggota dan buku
$anggota = mysqli_query($conn, "SELECT * FROM anggota");
$buku = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <div class="form-header">
        <h3>Form Edit Peminjaman</h3>
    </div>

    <div class="form-body">
        <form method="POST">

            <div class="form-group">
                <label>Anggota</label>
                <select name="id_anggota" required>
                    <option value="">Pilih Anggota</option>
                    <?php while($row = mysqli_fetch_assoc($anggota)) { ?>
                        <option value="<?php echo $row['id']; ?>" <?php if($row['id'] == $data['id_anggota']) echo 'selected'; ?>><?php echo $row['nama']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Buku</label>
                <select name="id_buku" required>
                    <option value="">Pilih Buku</option>
                    <?php while($row = mysqli_fetch_assoc($buku)) { ?>
                        <option value="<?php echo $row['id']; ?>" <?php if($row['id'] == $data['id_buku']) echo 'selected'; ?>><?php echo $row['judul']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" value="<?php echo $data['tgl_pinjam']; ?>" required>
            </div>

            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tgl_kembali" value="<?php echo $data['tgl_kembali']; ?>" required>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="dipinjam" <?php if($data['status'] == 'dipinjam') echo 'selected'; ?>>Dipinjam</option>
                    <option value="dikembalikan" <?php if($data['status'] == 'dikembalikan') echo 'selected'; ?>>Dikembalikan</option>
                    <option value="terlambat" <?php if($data['status'] == 'terlambat') echo 'selected'; ?>>Terlambat</option>
                </select>
            </div>

            <div class="form-group">
                <label>Denda</label>
                <input type="number" name="denda" value="<?php echo $data['denda']; ?>" step="0.01">
            </div>

            <div class="form-action">
                <button type="submit" name="update" class="btn-simpan">Update</button>
                <a href="data_peminjaman.php" class="btn-batal">Batal</a>
            </div>

        </form>
    </div>

</div>

<div class="footer">
    &copy; 2024 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>