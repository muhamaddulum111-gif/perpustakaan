<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: data_buku.php");
    exit();
}

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun = mysqli_real_escape_string($conn, $_POST['tahun']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);

    if ($_FILES['foto_sampul']['name'] != "") {
        $nama_file = $_FILES['foto_sampul']['name'];
        $tmp_name = $_FILES['foto_sampul']['tmp_name'];
        $foto_sampul = time() . "_" . $nama_file;
        $path = "../img/" . $foto_sampul;

        if (move_uploaded_file($tmp_name, $path)) {
            if (!empty($data['foto_sampul']) && file_exists("../img/" . $data['foto_sampul'])) {
                unlink("../img/" . $data['foto_sampul']);
            }
            mysqli_query($conn, "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun='$tahun', stok='$stok', foto_sampul='$foto_sampul' WHERE id='$id'");
        }
    } else {
        mysqli_query($conn, "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun='$tahun', stok='$stok' WHERE id='$id'");
    }

    echo "<script>alert('Data berhasil diupdate!'); window.location='data_buku.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku | Sistem Perpustakaan</title>
    <style>
        :root {
            --primary: #4361ee;
            --bg: #f0f2f5;
            --white: #ffffff;
            --text: #333;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: var(--bg);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-container {
            background: var(--white);
            width: 100%;
            max-width: 600px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h3 {
            font-size: 28px;
            color: var(--primary);
            margin: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full-width { grid-column: span 2; }

        .form-group { margin-bottom: 15px; }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
            color: #555;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        /* Desain Khusus Bagian Sampul */
        .upload-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .preview-box {
            text-align: center;
        }

        .preview-img {
            width: 80px;
            height: 110px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            background: #eee;
        }

        .form-action {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }

        .btn-update {
            flex: 2;
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-batal {
            flex: 1;
            background: #e4e6eb;
            color: #4b4b4b;
            text-decoration: none;
            text-align: center;
            padding: 14px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 16px;
        }

        .footer {
            position: absolute;
            bottom: 20px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-header">
        <h3>Edit Informasi Buku</h3>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Judul Buku</label>
                <input type="text" name="judul" value="<?php echo $data['judul']; ?>" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" value="<?php echo $data['penulis']; ?>" required>
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit" value="<?php echo $data['penerbit']; ?>" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <select name="tahun">
                    <?php
                    for ($i = date('Y'); $i >= 2000; $i--) {
                        $sel = ($i == $data['tahun']) ? 'selected' : '';
                        echo "<option value='$i' $sel>$i</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Stok Buku</label>
                <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required>
            </div>

            <div class="form-group full-width">
                <label>Update Sampul Buku</label>
                <div class="upload-section">
                    <div class="preview-box">
                        <?php if(!empty($data['foto_sampul'])): ?>
                            <img src="../img/<?php echo $data['foto_sampul']; ?>" class="preview-img">
                            <p style="font-size: 10px; margin: 5px 0 0;">Sampul Saat Ini</p>
                        <?php else: ?>
                            <div class="preview-img" style="display:flex; align-items:center; justify-content:center; font-size:10px;">No Image</div>
                        <?php endif; ?>
                    </div>
                    <div style="flex:1">
                        <input type="file" name="foto_sampul" accept="image/*">
                        <p style="font-size: 11px; color: #777; margin-top: 8px;">*Biarkan kosong jika tidak ingin mengubah sampul.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-action">
            <button type="submit" name="update" class="btn-update">Simpan Perubahan</button>
            <a href="data_buku.php" class="btn-batal">Batal</a>
        </div>
    </form>
</div>

<div class="footer">
    &copy; 2026 Sistem Perpustakaan - <strong>mbyrul</strong>
</div>

</body>
</html>
