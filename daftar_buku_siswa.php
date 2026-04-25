<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.html");
    exit();
}

$search = isset($_POST['search']) ? mysqli_real_escape_string($conn, $_POST['search']) : '';

// Query ambil buku
if ($search) {
    $query = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0 AND (judul LIKE '%$search%' OR penulis LIKE '%$search%') ORDER BY judul ASC");
} else {
    $query = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0 ORDER BY judul ASC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku | E-Perpus</title>
    <style>
        :root {
            --primary: #4361ee;
            --bg: #f8f9fc;
            --text: #2b2d42;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
        }

        .wrapper { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #fff;
            padding: 30px 20px;
            border-right: 1px solid #eef0f2;
            flex-shrink: 0;
        }
        .sidebar h2 { color: var(--primary); text-align: center; margin-bottom: 30px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li a {
            display: block;
            padding: 12px 15px;
            text-decoration: none;
            color: #6c757d;
            border-radius: 10px;
            margin-bottom: 5px;
        }
        .sidebar ul li.active a, .sidebar ul li a:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            font-weight: 600;
        }

        /* Main Content */
        .main { flex-grow: 1; padding: 40px; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        /* Search Bar Modern */
        .search-box { display: flex; gap: 10px; }
        .search-box input {
            padding: 10px 20px;
            border: 1px solid #ddd;
            border-radius: 25px;
            width: 250px;
            outline: none;
        }
        .search-box button {
            padding: 10px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
        }

        /* GRID CARD */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 30px;
        }

        .book-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }

        .book-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }

        .book-img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            background: #eee;
        }

        .book-info { padding: 15px; flex-grow: 1; }
        .book-info h4 { margin: 0 0 5px; font-size: 16px; color: var(--text); }
        .book-info p { margin: 0; font-size: 13px; color: #888; }
        
        .book-footer {
            padding: 15px;
            border-top: 1px solid #f1f1f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stok-badge {
            font-size: 11px;
            background: #e8f5e9;
            color: #4caf50;
            padding: 4px 8px;
            border-radius: 5px;
            font-weight: 600;
        }

        .btn-pinjam {
            text-decoration: none;
            background: var(--primary);
            color: white;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .footer { text-align: center; padding: 40px; color: #ccc; font-size: 12px; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <h2>📚 E-Perpus</h2>
        <ul>
            <li><a href="dashboard_siswa.php">Dashboard</a></li>
            <li class="active"><a href="daftar_buku_siswa.php">Lihat Buku</a></li>
            <li><a href="buku_dipinjam_siswa.php">Buku Saya</a></li>
            <li><a href="riwayat_siswa.php">Riwayat</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <div class="header-flex">
            <h2>Katalog Buku</h2>
            <form class="search-box" method="POST">
                <input type="text" name="search" placeholder="Cari judul atau penulis..." value="<?= $search ?>">
                <button type="submit">Cari</button>
            </form>
        </div>

        <div class="book-grid">
            <?php while($row = mysqli_fetch_assoc($query)) : ?>
            <div class="book-card">
                <!-- Sampul Buku -->
                <?php if(!empty($row['foto_sampul'])) : ?>
                    <img src="../img/<?= $row['foto_sampul'] ?>" class="book-img" alt="Sampul">
                <?php else : ?>
                    <div class="book-img" style="display:flex; align-items:center; justify-content:center; color:#ccc;">No Cover</div>
                <?php endif; ?>

                <div class="book-info">
                    <h4><?= $row['judul'] ?></h4>
                    <p><?= $row['penulis'] ?> (<?= $row['tahun'] ?>)</p>
                </div>

                <div class="book-footer">
                    <span class="stok-badge">Tersedia: <?= $row['stok'] ?></span>
                    <a href="form_peminjaman_siswa.php?id_buku=<?= $row['id'] ?>" class="btn-pinjam">Pinjam</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="footer">
            &copy; 2026 Sistem Perpustakaan - <strong>mbyrul</strong>
        </div>
    </div>
</div>

</body>
</html>
