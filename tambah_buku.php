<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit();
}

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);

    // Proses Upload Sampul dengan Nama Unik (mencegah file tertimpa)
    $nama_file = $_FILES['foto_sampul']['name'];
    $tmp_name = $_FILES['foto_sampul']['tmp_name'];
    $foto_sampul = time() . "_" . $nama_file;
    
    // Perbaikan PATH: Naik satu tingkat ke folder img
    $path = "../img/" . $foto_sampul;

    if (move_uploaded_file($tmp_name, $path)) {
        $query = "INSERT INTO buku (judul, penulis, penerbit, tahun, stok, foto_sampul) 
                  VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$stok', '$foto_sampul')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>
                alert('Data berhasil ditambahkan!');
                window.location='data_buku.php';
            </script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah gambar! Pastikan folder ../img/ tersedia.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku | Admin Perpustakaan</title>
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --bg-color: #f8f9fa;
            --text-color: #2b2d42;
            --white: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .form-container {
            width: 90%;
            max-width: 500px;
            background: var(--white);
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .form-header h3 {
            margin-top: 0;
            color: var(--primary-color);
            text-align: center;
            font-size: 24px;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .form-action {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-simpan {
            flex: 2;
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-simpan:hover {
            background: var(--secondary-color);
        }

        .btn-batal {
            flex: 1;
            background: #e9ecef;
            color: #495057;
            text-align: center;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            transition: background 0.3s;
        }

        .btn-batal:hover {
            background: #dee2e6;
        }

        .footer {
            margin-top: auto;
            text-align: center;
            padding: 20px;
            font-size: 13px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-header">
        <h3>Tambah Koleksi Buku</h3>
    </div>

    <div class="form-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" placeholder="Masukkan judul buku" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" placeholder="Nama penulis" required>
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit" placeholder="Nama penerbit" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <select name="tahun" required>
                    <option value="" disabled selected>-- Pilih Tahun --</option>
                    <?php
                    for ($i = date('Y'); $i >= 2000; $i--) {
                        echo "<option value='$i'>$i</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Stok Tersedia</label>
                <input type="number" name="stok" min="0" placeholder="0" required>
            </div>

             <div class="form-group">
                <label>Foto Sampul (JPG/PNG)</label>
                <input type="file" name="foto_sampul" accept="image/*" required>
            </div>

            <div class="form-action">
                <button type="submit" name="simpan" class="btn-simpan">Simpan Data</button>
                <a href="data_buku.php" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>
</div>

<div class="footer">
    &copy; 2026 Sistem Perpustakaan - <strong>mbyrul</strong>
</div>

</body>
</html>
