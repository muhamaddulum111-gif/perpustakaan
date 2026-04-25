<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.html");
    exit();
}

$id_anggota = $_SESSION['id_anggota'];

// Ambil buku yang sedang dipinjam + JOIN ke tabel buku untuk ambil sampul
$query = mysqli_query($conn, "SELECT peminjaman.*, buku.foto_sampul 
    FROM peminjaman 
    LEFT JOIN buku ON peminjaman.judul_buku = buku.judul 
    WHERE peminjaman.id_anggota='$id_anggota' AND peminjaman.status='dipinjam' 
    ORDER BY peminjaman.tgl_pinjam DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Saya | E-Perpus</title>
    <style>
        :root {
            --primary: #4361ee;
            --bg: #f8f9fc;
            --white: #ffffff;
            --text: #2b2d42;
            --danger: #e71d36;
            --success: #4caf50;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            padding: 0;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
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

        /* MAIN CONTENT */
        .main {
            flex-grow: 1;
            padding: 40px;
            box-sizing: border-box;
        }

        .header-title h2 { margin: 0; font-size: 26px; }
        .header-title p { color: #888; margin: 5px 0 30px; }

        /* TABLE CONTAINER */
        .table-box {
            background: var(--white);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: #adb5bd; font-size: 12px; border-bottom: 1px solid #f1f1f1; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; font-size: 14px; vertical-align: middle; }

        /* BUKU STYLING */
        .td-buku { display: flex; align-items: center; gap: 15px; }
        .img-table { width: 45px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }

        /* SISA HARI BADGE */
        .sisa-hari {
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
        }
        .aman { background: #e8f5e9; color: #2e7d32; }
        .warning { background: #fff3e0; color: #ef6c00; }
        .terlambat { background: #ffebee; color: #c62828; }

        /* BUTTON */
        .btn-kembali {
            background: var(--primary);
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-kembali:hover { background: #3351d1; box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2); }

        .footer { text-align: center; padding: 40px; color: #ccc; font-size: 12px; }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>📚 E-Perpus</h2>
        <ul>
            <li><a href="dashboard_siswa.php">Dashboard</a></li>
            <li><a href="daftar_buku_siswa.php">Lihat Buku</a></li>
            <li class="active"><a href="buku_dipinjam_siswa.php">Buku Saya</a></li>
            <li><a href="riwayat_siswa.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div class="header-title">
            <h2>Pinjaman Aktif</h2>
            <p>Daftar buku yang sedang kamu bawa saat ini.</p>
        </div>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tgl Kembali</th>
                        <th>Sisa Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($query) > 0) {
                        $no = 1;
                        while($row = mysqli_fetch_assoc($query)) { 
                            $tgl_kembali = strtotime($row['tgl_kembali']);
                            $tgl_hari_ini = strtotime(date('Y-m-d'));
                            $sisa_hari = ceil(($tgl_kembali - $tgl_hari_ini) / (60 * 60 * 24));
                            
                            // Logika warna sisa hari
                            $class = "aman";
                            if ($sisa_hari < 0) { $class = "terlambat"; }
                            elseif ($sisa_hari <= 2) { $class = "warning"; }
                    ?>
                    <tr>
                        <td class="td-buku">
                            <?php if(!empty($row['foto_sampul'])): ?>
                                <img src="../img/<?php echo $row['foto_sampul']; ?>" class="img-table">
                            <?php else: ?>
                                <div class="img-table" style="background:#f0f0f0;"></div>
                            <?php endif; ?>
                            <div>
                                <strong style="display:block;"><?php echo $row['judul_buku']; ?></strong>
                                <small style="color:#aaa;">Pinjam: <?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></small>
                            </div>
                        </td>
                        <td><?php echo date('d M Y', strtotime($row['tgl_kembali'])); ?></td>
                        <td>
                            <span class="sisa-hari <?php echo $class; ?>">
                                <?php 
                                if ($sisa_hari < 0) { echo "Terlambat " . abs($sisa_hari) . " Hari"; }
                                elseif ($sisa_hari == 0) { echo "Batas Hari Ini"; }
                                else { echo $sisa_hari . " Hari Lagi"; }
                                ?>
                            </span>
                        </td>
                        <td><span style="font-size: 12px; color: #ff9800; font-weight: 700;">● Dipinjam</span></td>
                        <td>
                            <a href="form_pengembalian_siswa.php?id_peminjaman=<?php echo $row['id']; ?>" class="btn-kembali">Kembalikan</a>
                        </td>
                    </tr>
                    <?php } 
                    } else { ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 50px; color: #999;">Kamu tidak sedang meminjam buku apa pun.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="footer">
            &copy; 2026 Sistem Perpustakaan - <strong>mbyrul</strong>
        </div>
    </div>
</div>

</body>
</html>
