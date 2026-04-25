<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.html");
}

$id_anggota = $_SESSION['id_anggota'];

if (isset($_POST['kembalikan'])) {
    $id_peminjaman = mysqli_real_escape_string($conn, $_POST['id_peminjaman']);
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $tgl_pengembalian_actual = mysqli_real_escape_string($conn, $_POST['tgl_pengembalian_actual']);
    $denda = mysqli_real_escape_string($conn, $_POST['denda']);
    $kondisi_buku = mysqli_real_escape_string($conn, $_POST['kondisi_buku']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    // Validasi peminjaman ada
    $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM peminjaman WHERE id='$id_peminjaman' AND id_anggota='$id_anggota'"));
    
    if (!$check) {
        echo "<script>alert('Data peminjaman tidak ditemukan!'); window.location='buku_dipinjam_siswa.php';</script>";
        exit;
    }

    // Update status peminjaman menjadi dikembalikan
    $query = mysqli_query($conn, "UPDATE peminjaman SET 
        status='dikembalikan', 
        denda='$denda',
        tgl_kembali='$tgl_pengembalian_actual'
        WHERE id='$id_peminjaman'");

    if ($query) {
        // Tambah stok buku kembali
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id='$id_buku'");

        // Jika ada denda, buat record pengembalian dengan denda
        if ($denda > 0) {
            echo "<script>
                alert('Buku berhasil dikembalikan!\\n\\nAnda memiliki denda sebesar: Rp " . number_format($denda, 0, ',', '.') . "\\n\\nSilahkan lakukan pembayaran denda ke petugas perpustakaan.');
                window.location='buku_dipinjam_siswa.php';
            </script>";
        } else {
            echo "<script>
                alert('Buku berhasil dikembalikan! Terimakasih telah mengembalikan tepat waktu.');
                window.location='buku_dipinjam_siswa.php';
            </script>";
        }
    } else {
        echo "<script>alert('Pengembalian gagal: " . mysqli_error($conn) . "'); window.location='buku_dipinjam_siswa.php';</script>";
    }
} else {
    header("Location: buku_dipinjam_siswa.php");
}
?>