<?php
include 'koneksi.php';

// Tambah data anggota siswa untuk testing
$sql = "INSERT INTO anggota (nama, alamat, telepon) VALUES 
    ('Ahmad Ridho', 'Jl. Merdeka No. 123, Jakarta', '081234567890'),
    ('Siti Nurhaliza', 'Jl. Sudirman No. 456, Bandung', '081234567891'),
    ('Budi Santoso', 'Jl. Gatot Subroto No. 789, Surabaya', '081234567892'),
    ('Dewi Lestari', 'Jl. Ahmad Yani No. 321, Medan', '081234567893'),
    ('Eka Putra', 'Jl. Diponegoro No. 654, Yogyakarta', '081234567894')";

if (mysqli_query($conn, $sql)) {
    echo "✓ Data anggota siswa berhasil ditambahkan!<br><br>";
    echo "Berikut adalah ID anggota yang dapat digunakan untuk registrasi:<br>";
    
    $result = mysqli_query($conn, "SELECT id, nama FROM anggota ORDER BY id DESC LIMIT 5");
    echo "<ul>";
    while($row = mysqli_fetch_assoc($result)) {
        echo "<li>ID: " . $row['id'] . " - Nama: " . $row['nama'] . "</li>";
    }
    echo "</ul>";
    
    echo "<br><strong>Cara Testing:</strong><br>";
    echo "1. Kunjungi halaman register.php<br>";
    echo "2. Pilih role 'Siswa'<br>";
    echo "3. Pilih salah satu nama anggota di dropdown<br>";
    echo "4. Masukkan username dan password, lalu daftar<br>";
    echo "5. Login dengan akun yang sudah dibuat<br>";
    echo "6. Nikmati fitur perpustakaan!<br>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>