<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM anggota WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: data_anggota.php");
}

// proses update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

    mysqli_query($conn, "UPDATE anggota SET 
        nama='$nama',
        alamat='$alamat',
        telepon='$telepon'
        WHERE id='$id'");

    echo "<script>
        alert('Data berhasil diupdate!');
        window.location='data_anggota.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <div class="form-header">
        <h3>Form Edit Anggota</h3>
    </div>

    <div class="form-body">
        <form method="POST">

            <div class="form-group">
                <label>Nama Anggota</label>
                <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required><?php echo $data['alamat']; ?></textarea>
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="telepon" value="<?php echo $data['telepon']; ?>" required>
            </div>

            <div class="form-action">
                <button type="submit" name="update" class="btn-simpan">Update</button>
                <a href="data_anggota.php" class="btn-batal">Batal</a>
            </div>

        </form>
    </div>

</div>

<div class="footer">
    &copy; 2024 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>