<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Produk.php';

// Pastikan request menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah.php');
    exit;
}

// Mengambil input
$namaInput = $_POST['nama_produk'] ?? '';
$hargaInput = $_POST['harga'] ?? '';
$stokInput = $_POST['stok'] ?? '';

$namaProduk = is_string($namaInput)
    ? trim($namaInput)
    : '';

$harga = is_string($hargaInput) || is_int($hargaInput)
    ? (string)$hargaInput
    : '';

$stok = is_string($stokInput) || is_int($stokInput)
    ? (string)$stokInput
    : '';

$_SESSION['old_produk'] = [
    'nama_produk' => $namaProduk,
    'harga' => $harga,
    'stok' => $stok
];

$errors = [];

// Validasi nama produk
$panjangNama = function_exists('mb_strlen')
    ? mb_strlen($namaProduk, 'UTF-8')
    : strlen($namaProduk);

if ($namaProduk === '') {
    $errors[] = 'Nama produk wajib diisi.';
} elseif ($panjangNama > 100) {
    $errors[] = 'Nama produk maksimal 100 karakter.';
}

// Validasi harga
$hargaValid = preg_match('/^\d+$/', $harga)
    ? filter_var($harga, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0]
    ])
    : false;

if ($harga === '') {
    $errors[] = 'Harga wajib diisi.';
} elseif ($hargaValid === false) {
    $errors[] = 'Harga harus berupa angka bulat non-negatif.';
}

// Validasi stok
$stokValid = preg_match('/^\d+$/', $stok)
    ? filter_var($stok, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0]
    ])
    : false;

if ($stok === '') {
    $errors[] = 'Stok wajib diisi.';
} elseif ($stokValid === false) {
    $errors[] = 'Stok harus berupa angka bulat non-negatif.';
}

// Jika validasi gagal
if (!empty($errors)) {

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Validasi Gagal',
        'text' => implode(' ', $errors)
    ];

    header('Location: tambah.php');
    exit;
}

// Membuat objek Produk
$produk = new Produk($pdo);

try {

    // Menyimpan data produk
    $id = $produk->create(
        $namaProduk,
        $hargaValid,
        $stokValid
    );

    unset($_SESSION['old_produk']);

    $_SESSION['flash'] = [
        'icon' => 'success',
        'title' => 'Berhasil!',
        'text' => 'Data produk berhasil ditambahkan.'
    ];

    header('Location: ../../index.php');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Terjadi Kesalahan',
        'text' => 'Data produk gagal disimpan.'
    ];

    header('Location: tambah.php');
    exit;
}