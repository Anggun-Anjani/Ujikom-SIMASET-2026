<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Produk.php';

// Hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Permintaan Tidak Valid',
        'text' => 'Penghapusan harus dilakukan melalui aplikasi.'
    ];

    header('Location: ../../index.php');
    exit;
}

// Validasi ID
$idInput = $_POST['id'] ?? '';

$id = is_string($idInput)
    ? filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    )
    : false;

// Jika ID tidak valid
if ($id === false) {

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'ID Tidak Valid',
        'text' => 'ID produk tidak valid.'
    ];

    header('Location: ../../index.php');
    exit;
}

// Membuat objek Produk
$produk = new Produk($pdo);

try {

    // Proses penghapusan
    $berhasil = $produk->delete($id);

    if ($berhasil) {

        $_SESSION['flash'] = [
            'icon' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Data produk berhasil dihapus.'
        ];

    } else {

        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Data Tidak Ditemukan',
            'text' => 'Produk tidak tersedia atau sudah dihapus.'
        ];
    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Terjadi Kesalahan',
        'text' => 'Data produk gagal dihapus.'
    ];
}

header('Location: ../../index.php');
exit;
