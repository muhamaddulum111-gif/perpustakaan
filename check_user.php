<?php
include 'koneksi.php';

// Check apakah tabel user ada dan lihat isinya
$result = mysqli_query($conn, "SELECT * FROM user");

if ($result) {
    echo "<h2>Data User di Database:</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password Hash</th><th>Role</th></tr>";
    
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['password'] . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    
    // Test password admin123
    $password = MD5('admin123');
    echo "<p><strong>Password 'admin123' dalam MD5:</strong> " . $password . "</p>";
    
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>