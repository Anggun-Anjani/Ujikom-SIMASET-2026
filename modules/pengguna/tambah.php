<?php

declare(strict_types=1);

session_start();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$old = $_SESSION['old_pengguna'] ?? [];
unset($_SESSION['old_pengguna']);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna - SIMASET</title>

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
        <h3 class="fw-bold">Tambah Pengguna</h3>
        <p class="text-secondary">
            Masukkan informasi pengguna baru.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="simpan.php" method="POST">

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
                        value="<?= e($old['nama'] ?? '') ?>"
                        placeholder="Masukkan nama pengguna"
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
                        value="<?= e($old['email'] ?? '') ?>"
                        placeholder="contoh@email.com"
                        required
                    >

                    <div class="form-text">
                        Email harus valid dan belum digunakan.
                    </div>

                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Simpan Pengguna
                    </button>

                    <a href="../../index.php"
                       class="btn btn-secondary">
                        Batal
                    </a>

                </div>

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