<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
}

// proses simpan
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

    mysqli_query($conn, "INSERT INTO anggota 
    (nama, alamat, telepon) VALUES (
        '$nama',
        '$alamat',
        '$telepon'
    )");

    echo "<script>
        alert('Data berhasil ditambahkan!');
        window.location='data_anggota.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <div class="form-header">
        <h3>Form Tambah Anggota</h3>
    </div>

    <div class="form-body">
        <form method="POST">

            <div class="form-group">
                <label>Nama Anggota</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required></textarea>
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="telepon" required>
            </div>

            <div class="form-action">
                <button type="submit" name="simpan" class="btn-simpan">Simpan</button>
                <a href="data_anggota.php" class="btn-batal">Batal</a>
            </div>

        </form>
    </div>

</div>

<div class="footer">
    &copy; 2026 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>