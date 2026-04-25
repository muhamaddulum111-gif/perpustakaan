<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.html");
}

$id_anggota = $_SESSION['id_anggota'];

// Ambil data anggota
$anggota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM anggota WHERE id='$id_anggota'"));

// Hitung total denda yang belum dibayar
$denda_result = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(denda) as total_denda FROM peminjaman WHERE id_anggota='$id_anggota' AND status='dikembalikan' AND denda > 0"));
$total_denda = $denda_result['total_denda'] ? $denda_result['total_denda'] : 0;

// Hitung statistik
$total_pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota='$id_anggota'"));
$sedang_pinjam = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota='$id_anggota' AND status='dipinjam'"));
$sudah_kembali = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota='$id_anggota' AND status='dikembalikan'"));
$terlambat = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota='$id_anggota' AND status='terlambat'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profil Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>📚</h2>
        <ul>
            <li><a href="dashboard_siswa.php">Dashboard</a></li>
            <li><a href="daftar_buku_siswa.php">Lihat Buku</a></li>
            <li><a href="buku_dipinjam_siswa.php">Buku Saya</a></li>
            <li><a href="riwayat_siswa.php">Riwayat</a></li>
            <li class="active"><a href="profil_siswa.php">Profil</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="main">

        <h2>👤 Profil Saya</h2>

        <div class="content">
            <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                
                <h3>📋 Data Diri</h3>
                <table style="width: 100%; margin-bottom: 30px;">
                    <tr>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9; font-weight: 500; width: 30%;">Nama Lengkap</td>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9;"><?php echo $anggota['nama']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9; font-weight: 500;">ID Anggota</td>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9;"><?php echo $anggota['id']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9; font-weight: 500;">Username</td>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9;"><?php echo $_SESSION['username']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9; font-weight: 500;">Alamat</td>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9;"><?php echo $anggota['alamat']; ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9; font-weight: 500;">Telepon</td>
                        <td style="padding: 12px 0; border-bottom: 1px solid #e1e5e9;"><?php echo $anggota['telepon']; ?></td>
                    </tr>
                </table>

                <h3>📊 Statistik Peminjaman</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 10px; color: white; text-align: center;">
                        <p style="margin: 0 0 10px 0; font-size: 2rem; font-weight: bold;"><?php echo $total_pinjam; ?></p>
                        <p style="margin: 0;">Total Peminjaman</p>
                    </div>
                    <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 20px; border-radius: 10px; color: white; text-align: center;">
                        <p style="margin: 0 0 10px 0; font-size: 2rem; font-weight: bold;"><?php echo $sedang_pinjam; ?></p>
                        <p style="margin: 0;">Sedang Dipinjam</p>
                    </div>
                    <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 20px; border-radius: 10px; color: white; text-align: center;">
                        <p style="margin: 0 0 10px 0; font-size: 2rem; font-weight: bold;"><?php echo $sudah_kembali; ?></p>
                        <p style="margin: 0;">Sudah Dikembalikan</p>
                    </div>
                </div>

                <h3>💰 Status Pembayaran Denda</h3>
                <div style="background: <?php echo $total_denda > 0 ? '#fff3cd' : '#d4edda'; ?>; padding: 20px; border-radius: 10px; border-left: 4px solid <?php echo $total_denda > 0 ? '#ffc107' : '#28a745'; ?>; margin-bottom: 30px;">
                    <p style="margin: 0; <?php echo $total_denda > 0 ? 'color: #856404;' : 'color: #155724;'; ?>">
                        <strong>Total Denda Belum Dibayar: Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></strong>
                        <?php if ($total_denda > 0) { ?>
                        <br><small>Silahkan lakukan pembayaran ke petugas perpustakaan</small>
                        <?php } else { ?>
                        <br><small>✓ Tidak ada denda yang belum dibayar</small>
                        <?php } ?>
                    </p>
                </div>

            </div>
        </div>

    </div>
</div>

<div class="footer">
    &copy; 2026 Sistem Perpustakaan - mbyrul
</div>

</body>
</html>