<?php
include 'koneksi.php';

// Alter table user to add id_anggota and update role enum
$sql = "ALTER TABLE user ADD COLUMN id_anggota INT NULL AFTER role";
mysqli_query($conn, $sql);

$sql = "ALTER TABLE user ADD CONSTRAINT fk_user_anggota FOREIGN KEY (id_anggota) REFERENCES anggota(id)";
mysqli_query($conn, $sql);

$sql = "ALTER TABLE user MODIFY COLUMN role ENUM('admin', 'petugas', 'siswa') NOT NULL";
mysqli_query($conn, $sql);

echo "Database updated successfully.";
?>