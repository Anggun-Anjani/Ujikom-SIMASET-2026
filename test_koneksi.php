<?php
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->query(
    "SELECT DATABASE() AS nama_database, VERSION() AS versi_database"
);

$data = $stmt->fetch();

echo "<h2>Koneksi Database Berhasil!</h2>";
echo "Database: " . htmlspecialchars($data['nama_database']);
echo "<br>";
echo "Versi Server: " . htmlspecialchars($data['versi_database']);
?>
