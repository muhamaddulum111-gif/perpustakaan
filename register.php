<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = MD5($_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $id_anggota = isset($_POST['id_anggota']) ? mysqli_real_escape_string($conn, $_POST['id_anggota']) : NULL;

    $query = mysqli_query($conn, "INSERT INTO user (username, password, role, id_anggota) VALUES ('$username', '$password', '$role', '$id_anggota')");

    if ($query) {
        echo "<script>
            alert('Pendaftaran berhasil!');
            window.location='login.html';
        </script>";
    } else {
        echo "<script>
            alert('Pendaftaran gagal: " . mysqli_error($conn) . "');
            window.location='register.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="left">
        <h2>Daftar Akun Baru</h2>
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="ilustrasi">
    </div>

    <div class="right">
        <form action="register.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <label>Role</label>
            <select name="role" id="role" required>
                <option value="">Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
                <option value="siswa">Siswa</option>
            </select>

            <div id="anggotaField" style="display: none;">
                <label>ID Anggota</label>
                <select name="id_anggota">
                    <option value="">Pilih Anggota</option>
                    <?php
                    $anggota = mysqli_query($conn, "SELECT * FROM anggota");
                    while($row = mysqli_fetch_assoc($anggota)) {
                        echo "<option value='" . $row['id'] . "'>" . $row['nama'] . " (ID: " . $row['id'] . ")</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" name="register" class="login">Daftar</button>
                <a href="login.html" class="register" style="text-decoration: none; display: inline-block; padding: 15px; text-align: center;">Login</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('role').addEventListener('change', function() {
    var role = this.value;
    var anggotaField = document.getElementById('anggotaField');
    if (role === 'siswa') {
        anggotaField.style.display = 'block';
    } else {
        anggotaField.style.display = 'none';
    }
});
</script>

<div class="footer">
    &copy; 2026 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>