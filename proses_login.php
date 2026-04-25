<?php
session_start();
include 'koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = MD5($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];
    $_SESSION['id_anggota'] = $data['id_anggota'];

    if ($data['role'] == 'admin') {
        header("Location: dashboard_admin.php");
    } elseif ($data['role'] == 'petugas') {
        header("Location: dashboard.php");
    } elseif ($data['role'] == 'siswa') {
        header("Location: dashboard_siswa.php");
    }
} else {
    echo "<script>
        alert('Login gagal!');
        window.location='login.html';
    </script>";
}
?>