<?php
include 'koneksi.php';

// Test login dengan username admin dan password admin123
$username = 'admin';
$password = MD5('admin123');

echo "<h2>Test Login</h2>";
echo "<p><strong>Username:</strong> " . $username . "</p>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "<p><strong>Password MD5:</strong> " . $password . "</p>";
echo "<hr>";

$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    echo "<h3 style='color: green;'>✓ Login BERHASIL!</h3>";
    echo "<p><strong>Username:</strong> " . $data['username'] . "</p>";
    echo "<p><strong>Role:</strong> " . $data['role'] . "</p>";
    echo "<p><strong>ID:</strong> " . $data['id'] . "</p>";
} else {
    echo "<h3 style='color: red;'>✗ Login GAGAL!</h3>";
    echo "<p>User tidak ditemukan di database</p>";
}

echo "<hr>";
echo "<p><a href='login.html'>Kembali ke Login</a></p>";

mysqli_close($conn);
?>