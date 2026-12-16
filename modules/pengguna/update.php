<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Pengguna.php';

// Hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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

// Mengambil input
$namaInput = $_POST['nama'] ?? '';
$emailInput = $_POST['email'] ?? '';

$nama = is_string($namaInput) ? trim($namaInput) : '';
$email = is_string($emailInput) ? trim($emailInput) : '';

// Menyimpan input untuk ditampilkan kembali jika gagal
$_SESSION['old_pengguna'] = [
    'nama' => $nama,
    'email' => $email
];

// Validasi input
$errors = [];

$panjangNama = function_exists('mb_strlen')
    ? mb_strlen($nama, 'UTF-8')
    : strlen($nama);

$panjangEmail = function_exists('mb_strlen')
    ? mb_strlen($email, 'UTF-8')
    : strlen($email);

if ($nama === '') {
    $errors[] = 'Nama wajib diisi.';
} elseif ($panjangNama > 100) {
    $errors[] = 'Nama maksimal 100 karakter.';
}

if ($email === '') {
    $errors[] = 'Email wajib diisi.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format email tidak valid.';
} elseif ($panjangEmail > 100) {
    $errors[] = 'Email maksimal 100 karakter.';
}

// Jika validasi gagal
if (!empty($errors)) {

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Validasi Gagal',
        'text' => implode(' ', $errors)
    ];

    header('Location: edit.php?id=' . $id);
    exit;
}

// Proses update database
$pengguna = new Pengguna($pdo);

try {

    $berhasil = $pengguna->update(
        $id,
        $nama,
        $email
    );

    if (!$berhasil) {

        unset($_SESSION['old_pengguna']);

        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Data Tidak Ditemukan',
            'text' => 'Pengguna tidak tersedia atau sudah dihapus.'
        ];

        header('Location: ../../index.php');
        exit;
    }

    unset($_SESSION['old_pengguna']);

    $_SESSION['flash'] = [
        'icon' => 'success',
        'title' => 'Berhasil!',
        'text' => 'Data pengguna berhasil diperbarui.'
    ];

    header('Location: ../../index.php');
    exit;

} catch (PDOException $e) {

    if ((int)($e->errorInfo[1] ?? 0) === 1062) {

        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Email Sudah Digunakan',
            'text' => 'Silakan gunakan email yang berbeda.'
        ];

    } else {

        error_log($e->getMessage());

        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Terjadi Kesalahan',
            'text' => 'Data pengguna gagal diperbarui.'
        ];
    }

    header('Location: edit.php?id=' . $id);
    exit;
}
