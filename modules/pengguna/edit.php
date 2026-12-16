<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Pengguna.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Validasi ID dari URL
$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($id === false || $id === null) {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'ID Tidak Valid',
        'text' => 'ID pengguna tidak ditemukan atau tidak valid.'
    ];

    header('Location: ../../index.php');
    exit;
}

// Membuat objek Pengguna
$pengguna = new Pengguna($pdo);

// Mengambil data berdasarkan ID
try {
    $data = $pengguna->getById($id);
} catch (PDOException $e) {
    error_log($e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Kesalahan Database',
        'text' => 'Data pengguna gagal diambil.'
    ];

    header('Location: ../../index.php');
    exit;
}

// Jika data tidak ditemukan
if ($data === null) {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Data Tidak Ditemukan',
        'text' => 'Pengguna yang ingin diubah tidak tersedia.'
    ];

    header('Location: ../../index.php');
    exit;
}

// Mengambil pesan dan input sebelumnya
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$old = $_SESSION['old_pengguna'] ?? [];
unset($_SESSION['old_pengguna']);

$nama = $old['nama'] ?? $data['nama'];
$email = $old['email'] ?? $data['email'];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Pengguna - SIMASET</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body style="background-color: #f4f6f9;">

<nav class="navbar navbar-dark" style="background-color: #1e293b;">
    <div class="container">

        <a class="navbar-brand fw-bold" href="../../index.php">
            SIMASET
        </a>

        <span class="text-white-50 small">
            Manajemen Data Pengguna
        </span>

    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Edit Pengguna</h3>

        <p class="text-secondary">
            Ubah informasi pengguna yang sudah terdaftar.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="update.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int)$data['id_pengguna'] ?>"
                >

                <div class="mb-3">

                    <label for="nama" class="form-label">
                        Nama Pengguna
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="nama"
                        name="nama"
                        maxlength="100"
                        value="<?= e($nama) ?>"
                        required
                    >

                </div>

                <div class="mb-4">

                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        maxlength="100"
                        value="<?= e($email) ?>"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="../../index.php"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($flash): ?>
<script>
Swal.fire({
    icon: <?= json_encode($flash['icon']) ?>,
    title: <?= json_encode($flash['title']) ?>,
    text: <?= json_encode($flash['text']) ?>,
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

</body>
</html>
