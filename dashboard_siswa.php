<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.html");
    exit();
}

$id_anggota = $_SESSION['id_anggota'];

// Ambil data statistik
$query_all = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota='$id_anggota'");
$total_pinjam = mysqli_num_rows($query_all);

$query_active = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota='$id_anggota' AND status='dipinjam'");
$jumlah_dipinjam = mysqli_num_rows($query_active);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | E-Perpus</title>
    <!-- Hapus link ke style.css lama agar tidak bentrok -->
    <style>
        :root {
            --primary: #4361ee;
            --bg: #f8f9fc;
            --white: #ffffff;
            --text: #2b2d42;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR FIX */
        .sidebar {
            width: 250px;
            background: var(--white);
            padding: 30px 20px;
            border-right: 1px solid #eef0f2;
            flex-shrink: 0;
        }

        .sidebar h2 { font-size: 22px; color: var(--primary); margin-bottom: 30px; text-align: center; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { margin-bottom: 10px; }
        .sidebar ul li a {
            display: block;
            padding: 12px 15px;
            text-decoration: none;
            color: #6c757d;
            border-radius: 10px;
            transition: 0.3s;
        }
        .sidebar ul li.active a, .sidebar ul li a:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            font-weight: 600;
        }

        /* MAIN CONTENT FIX */
        .main {
            flex-grow: 1;
            padding: 40px;
            box-sizing: border-box;
        }

        .welcome-msg h2 { margin: 0; font-size: 26px; }
        .welcome-msg p { color: #888; margin: 5px 0 30px; }

        /* CARDS FIX */
        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            flex: 1;
            padding: 20px;
            border-radius: 15px;
            color: white;
            box-shadow: 0 8px 15px rgba(0,0,0,0.05);
        }
        .card.blue { background: linear-gradient(135deg, #4361ee, #4895ef); }
        .card.cyan { background: linear-gradient(135deg, #2ec4b6, #38d1c3); }
        .card.purple { background: linear-gradient(135deg, #7209b7, #b5179e); }
        
        .card h3 { margin: 0; font-size: 14px; opacity: 0.8; }
        .card p { margin: 10px 0 0; font-size: 28px; font-weight: bold; }

        /* TABLE FIX */
        .table-box {
            background: var(--white);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: #adb5bd; font-size: 12px; border-bottom: 1px solid #f1f1f1; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; vertical-align: middle; }

        .td-buku { display: flex; align-items: center; gap: 15px; }
        .img-table { width: 40px; height: 55px; object-fit: cover; border-radius: 6px; }

        .status { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .status.dipinjam { background: #fff3e0; color: #ff9800; }
        .status.kembali { background: #e8f5e9; color: #4caf50; }

        .footer { text-align: center; padding: 30px; color: #ccc; font-size: 12px; }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>📚 E-Perpus</h2>
        <ul>
            <li class="active"><a href="dashboard_siswa.php">Dashboard</a></li>
            <li><a href="daftar_buku_siswa.php">Lihat Buku</a></li>
            <li><a href="buku_dipinjam_siswa.php">Buku Saya</a></li>
            <li><a href="riwayat_siswa.php">Riwayat</a></li>
            <li><a href="profil_siswa.php">Profil</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div class="welcome-msg">
            <h2>Dashboard</h2>
            <p>Selamat datang kembali, <strong><?php echo $_SESSION['username']; ?></strong>!</p>
        </div>

        <div class="cards">
            <div class="card blue">
                <h3>Total Pinjam</h3>
                <p><?php echo $total_pinjam; ?></p>
            </div>
            <div class="card cyan">
                <h3>Sedang Aktif</h3>
                <p><?php echo $jumlah_dipinjam; ?></p>
            </div>
            <div class="card purple">
                <h3>Selesai</h3>
                <p><?php echo $total_pinjam - $jumlah_dipinjam; ?></p>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin:0; font-size: 18px;">Riwayat Terbaru</h3>
            <a href="riwayat_siswa.php" style="color: var(--primary); text-decoration: none; font-size: 13px;">Lihat Semua</a>
        </div>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT peminjaman.*, buku.foto_sampul 
                            FROM peminjaman 
                            LEFT JOIN buku ON peminjaman.judul_buku = buku.judul 
                            WHERE peminjaman.id_anggota = '$id_anggota' 
                            ORDER BY peminjaman.tgl_pinjam DESC 
                            LIMIT 5";
                    
                    $recent = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($recent)) { 
                        $status_class = ($row['status'] == 'dipinjam') ? 'dipinjam' : 'kembali';
                    ?>
                    <tr>
                        <td class="td-buku">
                            <?php if(!empty($row['foto_sampul'])): ?>
                                <img src="../img/<?php echo $row['foto_sampul']; ?>" class="img-table">
                            <?php else: ?>
                                <div class="img-table" style="background:#f0f0f0;"></div>
                            <?php endif; ?>
                            <strong><?php echo $row['judul_buku']; ?></strong>
                        </td>
                        <td><?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></td>
                        <td><?php echo date('d M Y', strtotime($row['tgl_kembali'])); ?></td>
                        <td><span class="status <?php echo $status_class; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td><?php echo ($row['denda'] > 0) ? "Rp ".number_format($row['denda'],0,',','.') : "-"; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="footer">
            &copy; 2026 Sistem Perpustakaan - mbyrul
        </div>
    </div>
</div>

</body>
</html>
