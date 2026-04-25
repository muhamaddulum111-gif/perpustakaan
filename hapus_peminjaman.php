<?php
include 'koneksi.php';

$id = mysqli_real_escape_string($conn, $_GET['id']);
mysqli_query($conn, "DELETE FROM peminjaman WHERE id='$id'");

header("Location: data_peminjaman.php");
?>