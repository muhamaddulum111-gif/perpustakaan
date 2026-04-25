<?php
include 'koneksi.php';

// Get database info
$user_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user"));
$buku_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM buku"));
$anggota_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM anggota"));
$peminjaman_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM peminjaman"));

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status Aplikasi - Peminjaman Buku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .status-container {
            max-width: 800px;
            margin: 100px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .status-container h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .status-item {
            display: flex;
            justify-content: space-between;
            padding: 15px;
            margin: 10px 0;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        .status-item strong {
            color: #333;
        }
        .status-value {
            color: #667eea;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .success {
            color: #28a745;
        }
        .btn-group-center {
            text-align: center;
            margin-top: 30px;
        }
        .btn-group-center a {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            margin: 0 10px;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-group-center a:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body>

<div class="status-container">
    <h1>📚 Status Aplikasi Peminjaman Buku</h1>
    
    <div class="status-item">
        <strong>✓ Database Connection:</strong>
        <span class="status-value success">CONNECTED</span>
    </div>
    
    <div class="status-item">
        <strong>✓ Database Name:</strong>
        <span class="status-value">perpustakaan</span>
    </div>
    
    <div class="status-item">
        <strong>Data User:</strong>
        <span class="status-value"><?php echo $user_count; ?> user(s)</span>
    </div>
    
    <div class="status-item">
        <strong>Data Buku:</strong>
        <span class="status-value"><?php echo $buku_count; ?> buku</span>
    </div>
    
    <div class="status-item">
        <strong>Data Anggota:</strong>
        <span class="status-value"><?php echo $anggota_count; ?> anggota</span>
    </div>
    
    <div class="status-item">
        <strong>Data Peminjaman:</strong>
        <span class="status-value"><?php echo $peminjaman_count; ?> transaksi</span>
    </div>
    
    <hr style="margin: 20px 0; border: none; border-top: 1px solid #ddd;">
    
    <div style="background: #e8f5e9; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <h3 style="color: #27ae60; margin-top: 0;">✓ Sistem Login AKTIF</h3>
        <p><strong>Username:</strong> admin</p>
        <p><strong>Password:</strong> admin123</p>
        <p style="color: #666; font-size: 0.9rem;">Gunakan kredensial di atas untuk login ke aplikasi</p>
    </div>
    
    <div class="btn-group-center">
        <a href="login.html">Ke Halaman Login</a>
        <a href="test_login.php">Test Login</a>
    </div>
</div>

</body>
</html>