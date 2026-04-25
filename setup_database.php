<?php
// Script untuk membuat database dan tabel

$conn = mysqli_connect("localhost", "root", "", "");

// Buat database jika belum ada
$sql = "CREATE DATABASE IF NOT EXISTS perpustakaan";
if (mysqli_query($conn, $sql)) {
    echo "Database 'perpustakaan' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "<br>";
}

// Pilih database
mysqli_select_db($conn, "perpustakaan");

// Disable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

// Drop tables in correct order (child first)
$sql = "DROP TABLE IF EXISTS peminjaman";
mysqli_query($conn, $sql);

$sql = "DROP TABLE IF EXISTS buku";
mysqli_query($conn, $sql);

$sql = "DROP TABLE IF EXISTS anggota";
mysqli_query($conn, $sql);

$sql = "DROP TABLE IF EXISTS user";
mysqli_query($conn, $sql);

// Enable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

$sql = "CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas', 'siswa') NOT NULL,
    id_anggota INT NULL,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id)
)";
if (mysqli_query($conn, $sql)) {
    echo "Tabel 'user' berhasil dibuat.<br>";
} else {
    echo "Error creating table user: " . mysqli_error($conn) . "<br>";
}

// Buat tabel buku
$sql = "CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(255) NOT NULL,
    penerbit VARCHAR(255),
    tahun INT,
    stok INT NOT NULL
)";
if (mysqli_query($conn, $sql)) {
    echo "Tabel 'buku' berhasil dibuat.<br>";
} else {
    echo "Error creating table buku: " . mysqli_error($conn) . "<br>";
}

// Buat tabel anggota
$sql = "CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20)
)";
if (mysqli_query($conn, $sql)) {
    echo "Tabel 'anggota' berhasil dibuat.<br>";
} else {
    echo "Error creating table anggota: " . mysqli_error($conn) . "<br>";
}

// Buat tabel peminjaman
$sql = "CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT,
    id_buku INT,
    judul_buku VARCHAR(255),
    tgl_pinjam DATE,
    tgl_kembali DATE,
    status ENUM('dipinjam', 'dikembalikan', 'terlambat'),
    denda DECIMAL(10,2) DEFAULT 0,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id),
    FOREIGN KEY (id_buku) REFERENCES buku(id)
)";
if (mysqli_query($conn, $sql)) {
    echo "Tabel 'peminjaman' berhasil dibuat.<br>";
} else {
    echo "Error creating table peminjaman: " . mysqli_error($conn) . "<br>";
}

// Insert data contoh untuk user
$sql = "INSERT IGNORE INTO user (username, password, role) VALUES 
    ('admin', MD5('admin123'), 'admin'),
    ('petugas', MD5('petugas123'), 'petugas')";
if (mysqli_query($conn, $sql)) {
    echo "Data user contoh berhasil dimasukkan.<br>";
} else {
    echo "Error inserting user data: " . mysqli_error($conn) . "<br>";
}

// Insert data contoh untuk anggota
$sql = "INSERT IGNORE INTO anggota (nama, alamat, telepon) VALUES 
    ('John Doe', 'Jl. Sudirman No. 1', '08123456789'),
    ('Jane Smith', 'Jl. Thamrin No. 2', '08198765432')";
if (mysqli_query($conn, $sql)) {
    echo "Data anggota contoh berhasil dimasukkan.<br>";
} else {
    echo "Error inserting anggota data: " . mysqli_error($conn) . "<br>";
}

// Insert data contoh untuk peminjaman
$sql = "INSERT IGNORE INTO peminjaman (id_anggota, id_buku, judul_buku, tgl_pinjam, tgl_kembali, status) VALUES 
    (1, 1, 'Belajar PHP', '2024-01-01', '2024-01-08', 'dikembalikan'),
    (2, 2, 'Database MySQL', '2024-01-05', '2024-01-12', 'dipinjam')";
if (mysqli_query($conn, $sql)) {
    echo "Data peminjaman contoh berhasil dimasukkan.<br>";
} else {
    echo "Error inserting peminjaman data: " . mysqli_error($conn) . "<br>";
}

echo "<br>Setup database selesai! Anda dapat login dengan:<br>";
echo "Admin: username='admin', password='admin123'<br>";
echo "Petugas: username='petugas', password='petugas123'<br>";

mysqli_close($conn);
?>