# 📚 Aplikasi Sistem Peminjaman Buku

Aplikasi web modern untuk mengelola peminjaman dan pengembalian buku dengan fitur lengkap CRUD dan pencarian.

## 🚀 Fitur Utama

### Untuk Admin:
- ✅ **Pendaftaran User**: Daftar user baru dengan role admin/petugas
- ✅ **Login System**: Sistem login aman dengan MD5 password hashing
- ✅ **Dashboard**: Dashboard dengan statistik (Total Buku, Anggota, Peminjaman, Terlambat)
- ✅ **CRUD Data Buku**: Tambah, Edit, Hapus, dan Cari Buku
- ✅ **CRUD Data Anggota**: Tambah, Edit, Hapus, dan Cari Anggota
- ✅ **CRUD Transaksi Peminjaman**: 
  - Tambah Peminjaman (auto kurangi stok)
  - Edit Peminjaman
  - Pengembalian Buku (auto tambah stok, hitung denda)
  - Hapus Peminjaman
- ✅ **Pencarian Kondisi Tertentu**:
  - Cari Buku berdasarkan judul/penulis
  - Cari Anggota berdasarkan nama/alamat/telepon
  - Cari Peminjaman berdasarkan nama anggota/judul buku/status
- ✅ **Riwayat Peminjaman**: Lihat riwayat semua peminjaman
- ✅ **Logout**: Keluar dari aplikasi

## 🔐 Login Credentials

```
Username: admin
Password: admin123
Role: admin
```

## 💻 Teknologi

- **Backend**: PHP 8.1.25
- **Database**: MySQL (mysqli)
- **Frontend**: HTML5 + CSS3 + JavaScript
- **Server**: Apache 2.4.58
- **SSL**: OpenSSL 3.1.3

## 📁 Struktur File

```
peminjaman_buku/
├── index.php                 # Redirect ke status page
├── status.php                # Halaman status aplikasi
├── setup_database.php        # Script setup database
├── check_user.php            # Check data user di DB
├── test_login.php            # Test login system
│
├── koneksi.php              # Koneksi database
├── login.html               # Halaman login
├── register.php             # Halaman register user
├── proses_login.php         # Proses login
├── logout.php               # Proses logout
│
├── dashboard_admin.php      # Dashboard Admin
├── data_buku.php            # List Buku
├── tambah_buku.php          # Tambah Buku
├── edit_buku.php            # Edit Buku
├── hapus_buku.php           # Hapus Buku
│
├── data_anggota.php         # List Anggota
├── tambah_anggota.php       # Tambah Anggota
├── edit_anggota.php         # Edit Anggota
├── hapus_anggota.php        # Hapus Anggota
│
├── data_peminjaman.php      # List Peminjaman
├── tambah_peminjaman.php    # Tambah Peminjaman
├── edit_peminjaman.php      # Edit Peminjaman
├── pengembalian.php         # Pengembalian Buku
├── hapus_peminjaman.php     # Hapus Peminjaman
│
├── riwayat.php              # Riwayat Peminjaman
├── style.css                # Stylesheet (Gradient Purple-Blue)
└── login.css                # Login stylesheet
```

## 🎨 Desain

Aplikasi menggunakan desain modern dan elegan dengan:
- **Color Scheme**: Gradient purple-blue (#667eea ke #764ba2)
- **Responsive Design**: Compatible dengan desktop dan mobile
- **Font**: Segoe UI (modern dan clean)
- **Effects**: Smooth transitions dan hover effects

## 🗄️ Database Schema

### Tabel: user
```sql
id INT, username VARCHAR(50), password VARCHAR(255), role ENUM('admin', 'petugas')
```

### Tabel: buku
```sql
id INT, judul VARCHAR(255), penulis VARCHAR(255), penerbit VARCHAR(255), tahun INT, stok INT
```

### Tabel: anggota
```sql
id INT, nama VARCHAR(255), alamat TEXT, telepon VARCHAR(20)
```

### Tabel: peminjaman
```sql
id INT, id_anggota INT, id_buku INT, judul_buku VARCHAR(255), 
tgl_pinjam DATE, tgl_kembali DATE, status ENUM('dipinjam', 'dikembalikan', 'terlambat'), denda DECIMAL(10,2)
```

## 🚀 Cara Menggunakan

1. **Jalankan XAMPP**
   - Buka XAMPP Control Panel
   - Start Apache dan MySQL

2. **Setup Database**
   - Akses `http://localhost/peminjaman_buku/setup_database.php`
   - Tunggu hingga selesai

3. **Akses Aplikasi**
   - Buka `http://localhost/peminjaman_buku/`
   - Akan redirect ke halaman status
   - Klik "Ke Halaman Login"

4. **Login**
   - Username: `admin`
   - Password: `admin123`
   - Klik Login

5. **Gunakan Menu**
   - Gunakan sidebar untuk navigasi
   - Lakukan CRUD sesuai kebutuhan

## 🔒 Keamanan

- ✅ SQL Injection Prevention: `mysqli_real_escape_string()`
- ✅ Session Management: `session_start()` dan `$_SESSION`
- ✅ Password Hashing: MD5 encoding
- ✅ Foreign Key Constraints: Data integrity

## 📝 Fitur Pencarian

### Data Buku
Cari berdasarkan: Judul, Penulis

### Data Anggota
Cari berdasarkan: Nama, Alamat, Telepon

### Data Peminjaman
Cari berdasarkan: Nama Anggota, Judul Buku, Status

## ✨ Informasi Tambahan

- Semua form menggunakan validasi HTML5
- Semua aksi delete memiliki konfirmasi
- Auto-redirect setelah insert/update/delete
- Session checking di setiap halaman
- Responsive mobile-first design

## 📞 Dukungan

Jika ada error atau pertanyaan, silakan hubungi tim development.

---

**Versi**: 1.0.0  
**Last Update**: April 21, 2026  
**Author**: GitHub Copilot