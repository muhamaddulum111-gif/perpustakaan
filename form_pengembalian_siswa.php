<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.html");
}

$id_anggota = $_SESSION['id_anggota'];
$id_peminjaman = isset($_GET['id_peminjaman']) ? mysqli_real_escape_string($conn, $_GET['id_peminjaman']) : 0;

// Ambil data peminjaman
$peminjaman = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id='$id_peminjaman' AND id_anggota='$id_anggota'"));

if (!$peminjaman) {
    echo "<script>alert('Data peminjaman tidak ditemukan!'); window.location='buku_dipinjam_siswa.php';</script>";
    exit;
}

// Hitung denda jika terlambat
$tgl_kembali_seharusnya = strtotime($peminjaman['tgl_kembali']);
$tgl_hari_ini = strtotime(date('Y-m-d'));
$hari_terlambat = ceil(($tgl_hari_ini - $tgl_kembali_seharusnya) / (60 * 60 * 24));
$denda = 0;

if ($hari_terlambat > 0) {
    $denda = $hari_terlambat * 5000; // Rp 5.000 per hari
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Pengembalian Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <div class="form-header">
        <h3>📖 Form Pengembalian Buku</h3>
    </div>

    <form action="proses_pengembalian_siswa.php" method="POST">
        <input type="hidden" name="id_peminjaman" value="<?php echo $id_peminjaman; ?>">
        <input type="hidden" name="id_buku" value="<?php echo $peminjaman['id_buku']; ?>">

        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" value="<?php echo $peminjaman['judul_buku']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" value="<?php echo $peminjaman['tgl_pinjam']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Tanggal Seharusnya Dikembalikan</label>
            <input type="date" value="<?php echo $peminjaman['tgl_kembali']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Tanggal Pengembalian Actual</label>
            <input type="date" name="tgl_pengembalian_actual" value="<?php echo date('Y-m-d'); ?>" readonly>
        </div>

        <?php if ($hari_terlambat > 0) { ?>
        <div class="form-group" style="background: #fff3cd; padding: 15px; border-radius: 10px; border-left: 4px solid #ffc107;">
            <label style="color: #856404;">⚠️ Keterlambatan</label>
            <p style="margin: 10px 0 0 0; color: #856404;">
                <strong>Hari Terlambat:</strong> <?php echo $hari_terlambat; ?> hari<br>
                <strong>Denda:</strong> Rp <?php echo number_format($denda, 0, ',', '.'); ?>
            </p>
        </div>
        <?php } else { ?>
        <div class="form-group" style="background: #d4edda; padding: 15px; border-radius: 10px; border-left: 4px solid #28a745;">
            <p style="margin: 0; color: #155724;">✓ Dikembalikan tepat waktu, tidak ada denda.</p>
        </div>
        <?php } ?>

        <input type="hidden" name="denda" value="<?php echo $denda; ?>">

        <div class="form-group">
            <label>Kondisi Buku</label>
            <select name="kondisi_buku" required>
                <option value="">Pilih Kondisi Buku</option>
                <option value="baik">Baik</option>
                <option value="rusak_ringan">Rusak Ringan</option>
                <option value="rusak_berat">Rusak Berat</option>
            </select>
        </div>

        <div class="form-group">
            <label>Catatan (Opsional)</label>
            <textarea name="catatan" style="width: 100%; padding: 15px; border: 2px solid #e1e5e9; border-radius: 10px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100px;"></textarea>
        </div>

        <div class="form-action">
            <button type="submit" name="kembalikan" class="btn-simpan">Kembalikan Buku</button>
            <a href="buku_dipinjam_siswa.php" class="btn-batal" style="text-align: center;">Batal</a>
        </div>
    </form>
</div>

<div class="footer">
    &copy; 2024 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>