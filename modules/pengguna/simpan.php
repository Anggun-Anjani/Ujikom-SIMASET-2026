<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Pengguna.php';

// Pastikan data dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah.php');
    exit;
}

// Mengambil dan membersihkan input
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');

$errors = [];

// Validasi nama
$panjangNama = function_exists('mb_strlen')
    ? mb_strlen($nama, 'UTF-8')
    : strlen($nama);

if ($nama === '') {
    $errors[] = 'Nama pengguna wajib diisi.';
} elseif ($panjangNama > 100) {
    $errors[] = 'Nama maksimal 100 karakter.';
}

// Validasi email
$panjangEmail = function_exists('mb_strlen')
    ? mb_strlen($email, 'UTF-8')
    : strlen($email);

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

    $_SESSION['old_pengguna'] = [
        'nama' => $nama,
        'email' => $email
    ];

    header('Location: tambah.php');
    exit;
}

// Membuat objek Pengguna
$pengguna = new Pengguna($pdo);

try {

    // Menyimpan data ke database
    $id = $pengguna->create($nama, $email);

    $_SESSION['flash'] = [
        'icon' => 'success',
        'title' => 'Berhasil!',
        'text' => 'Data pengguna berhasil ditambahkan.'
    ];

    header('Location: ../../index.php');
    exit;

} catch (PDOException $e) {

    // Menangani email duplikat
    if ((int) ($e->errorInfo[1] ?? 0) === 1062) {

        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Email Sudah Digunakan',
            'text' => 'Silakan gunakan alamat email yang berbeda.'
        ];

    } else {

        error_log($e->getMessage());

        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Terjadi Kesalahan',
            'text' => 'Data pengguna gagal disimpan.'
        ];
    }

    $_SESSION['old_pengguna'] = [
        'nama' => $nama,
        'email' => $email
    ];

    header('Location: tambah.php');
    exit;
}