<?php

require_once __DIR__ . '/../classes/Database.php';

$database = new Database();

try {
    $pdo = $database->getConnection();
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
