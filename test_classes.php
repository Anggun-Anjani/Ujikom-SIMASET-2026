<?php

// Memanggil koneksi database
require_once __DIR__ . '/config/database.php';

// Memanggil class
require_once __DIR__ . '/classes/Pengguna.php';
require_once __DIR__ . '/classes/Produk.php';

// Membuat objek
$pengguna = new Pengguna($pdo);
$produk   = new Produk($pdo);

// Mengambil seluruh data
$dataPengguna = $pengguna->getAll();
$dataProduk   = $produk->getAll();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testing Class SIMASET</title>
</head>
<body>

    <h2>Pengujian Class SIMASET</h2>

    <h3>Data Pengguna</h3>

    <?php if (empty($dataPengguna)): ?>
        <p>Belum ada data pengguna.</p>
    <?php else: ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
            </tr>

            <?php foreach ($dataPengguna as $row): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$row['id_pengguna']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>


    <h3>Data Produk</h3>

    <?php if (empty($dataProduk)): ?>
        <p>Belum ada data produk.</p>
    <?php else: ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>

            <?php foreach ($dataProduk as $row): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$row['id_produk']) ?></td>
                    <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                    <td><?= htmlspecialchars((string)$row['harga']) ?></td>
                    <td><?= htmlspecialchars((string)$row['stok']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

</body>
</html>
