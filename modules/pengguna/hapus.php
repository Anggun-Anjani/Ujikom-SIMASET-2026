<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Pengguna.php';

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

if ($id === false) {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'ID Tidak Valid',
        'text' => 'ID pengguna tidak valid.'
    ];

    header('Location: ../../index.php');
    exit;
}

$pengguna = new Pengguna($pdo);

try {
    $data = $pengguna->getById($id);

    if ($data === null) {
        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Data Tidak Ditemukan',
            'text' => 'Pengguna tidak tersedia.'
        ];

        header('Location: ../../index.php');
        exit;
    }

    $berhasil = $pengguna->delete($id);

    $_SESSION['flash'] = [
        'icon' => $berhasil ? 'success' : 'error',
        'title' => $berhasil ? 'Berhasil!' : 'Penghapusan Gagal',
        'text' => $berhasil
            ? 'Data pengguna berhasil dihapus.'
            : 'Data pengguna gagal dihapus.'
    ];

} catch (PDOException $e) {
    error_log($e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Terjadi Kesalahan',
        'text' => 'Data pengguna gagal dihapus.'
    ];
}

header('Location: ../../index.php');
exit;
