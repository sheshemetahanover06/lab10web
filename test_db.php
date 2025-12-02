<?php
require_once 'database.php';

echo "<h2>Testing Koneksi Database</h2>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    echo "<p style='color: green;'>✓ Koneksi database BERHASIL!</p>";
    
    // Test query
    $result = $conn->query("SHOW TABLES");
    echo "<p>Jumlah tabel: " . $result->num_rows . "</p>";
    
    // Check mobil table
    $result = $conn->query("SELECT * FROM mobil LIMIT 1");
    echo "<p>Tabel mobil ada: " . ($result ? "YA" : "TIDAK") . "</p>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>✗ Koneksi database GAGAL: " . $e->getMessage() . "</p>";
}
?>