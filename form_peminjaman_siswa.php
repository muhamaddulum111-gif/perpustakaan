<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.html");
}

$id_anggota = $_SESSION['id_anggota'];
$id_buku = isset($_GET['id_buku']) ? mysqli_real_escape_string($conn, $_GET['id_buku']) : 0;

// Ambil data buku
$buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id='$id_buku'"));

if (!$buku) {
    echo "<script>alert('Buku tidak ditemukan!'); window.location='daftar_buku_siswa.php';</script>";
    exit;
}

// Proses peminjaman
if (isset($_POST['pinjam'])) {
    $tgl_pinjam = date('Y-m-d');
    $tgl_kembali = mysqli_real_escape_string($conn, $_POST['tgl_kembali']);
    $judul_buku = $buku['judul'];

    // Validasi tanggal
    if (strtotime($tgl_kembali) <= strtotime($tgl_pinjam)) {
        echo "<script>alert('Tanggal kembali harus setelah tanggal pinjam!'); window.location='form_peminjaman_siswa.php?id_buku=$id_buku';</script>";
        exit;
    }

    // Cek apakah siswa sudah meminjam buku yang sama dengan status dipinjam
    $check = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota='$id_anggota' AND id_buku='$id_buku' AND status='dipinjam'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Anda sudah meminjam buku ini!'); window.location='daftar_buku_siswa.php';</script>";
        exit;
    }

    // Insert peminjaman
    $query = mysqli_query($conn, "INSERT INTO peminjaman 
    (id_anggota, id_buku, judul_buku, tgl_pinjam, tgl_kembali, status) VALUES (
        '$id_anggota',
        '$id_buku',
        '$judul_buku',
        '$tgl_pinjam',
        '$tgl_kembali',
        'dipinjam'
    )");

    if ($query) {
        // Kurangi stok buku
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id='$id_buku'");

        echo "<script>
            alert('Peminjaman berhasil! Silahkan kembalikan buku sebelum ' . '$tgl_kembali');
            window.location='buku_dipinjam_siswa.php';
        </script>";
    } else {
        echo "<script>alert('Peminjaman gagal: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Peminjaman Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <div class="form-header">
        <h3>📖 Form Peminjaman Buku</h3>
    </div>

    <form action="form_peminjaman_siswa.php?id_buku=<?php echo $id_buku; ?>" method="POST">
        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" value="<?php echo $buku['judul']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Penulis</label>
            <input type="text" value="<?php echo $buku['penulis']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" value="<?php echo $buku['penerbit']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Stok Tersedia</label>
            <input type="text" value="<?php echo $buku['stok']; ?> eksemplar" readonly>
        </div>

        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" value="<?php echo date('Y-m-d'); ?>" readonly>
        </div>

        <div class="form-group">
            <label>Tanggal Pengembalian <span style="color: red;">*</span></label>
            <input type="date" name="tgl_kembali" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
        </div>

        <div class="form-action">
            <button type="submit" name="pinjam" class="btn-simpan">Pinjam Buku</button>
            <a href="daftar_buku_siswa.php" class="btn-batal" style="text-align: center;">Batal</a>
        </div>
    </form>
</div>

<div class="footer">
    &copy; 2024 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>