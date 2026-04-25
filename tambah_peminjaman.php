<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
}

// proses simpan
if (isset($_POST['simpan'])) {
    $id_anggota = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $tgl_pinjam = mysqli_real_escape_string($conn, $_POST['tgl_pinjam']);
    $tgl_kembali = mysqli_real_escape_string($conn, $_POST['tgl_kembali']);

    // Ambil judul buku
    $buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT judul FROM buku WHERE id='$id_buku'"));
    $judul_buku = $buku['judul'];

    mysqli_query($conn, "INSERT INTO peminjaman 
    (id_anggota, id_buku, judul_buku, tgl_pinjam, tgl_kembali, status) VALUES (
        '$id_anggota',
        '$id_buku',
        '$judul_buku',
        '$tgl_pinjam',
        '$tgl_kembali',
        'dipinjam'
    )");

    // Kurangi stok buku
    mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id='$id_buku'");

    echo "<script>
        alert('Peminjaman berhasil ditambahkan!');
        window.location='data_peminjaman.php';
    </script>";
}

// Ambil data anggota dan buku
$anggota = mysqli_query($conn, "SELECT * FROM anggota");
$buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <div class="form-header">
        <h3>Form Tambah Peminjaman</h3>
    </div>

    <div class="form-body">
        <form method="POST">

            <div class="form-group">
                <label>Anggota</label>
                <select name="id_anggota" required>
                    <option value="">Pilih Anggota</option>
                    <?php while($row = mysqli_fetch_assoc($anggota)) { ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo $row['nama']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Buku</label>
                <select name="id_buku" required>
                    <option value="">Pilih Buku</option>
                    <?php while($row = mysqli_fetch_assoc($buku)) { ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo $row['judul'] . ' (Stok: ' . $row['stok'] . ')'; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tgl_pinjam" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tgl_kembali" required>
            </div>

            <div class="form-action">
                <button type="submit" name="simpan" class="btn-simpan">Simpan</button>
                <a href="data_peminjaman.php" class="btn-batal">Batal</a>
            </div>

        </form>
    </div>

</div>

<div class="footer">
    &copy; 2026 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>