<?php

declare(strict_types=1);

session_start();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$old = $_SESSION['old_produk'] ?? [];
unset($_SESSION['old_produk']);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk - SIMASET</title>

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
            Manajemen Data Produk
        </span>

    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Tambah Produk</h3>

        <p class="text-secondary">
            Masukkan informasi produk baru.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="simpan.php" method="POST">

                <div class="mb-3">

                    <label for="nama_produk" class="form-label">
                        Nama Produk
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="nama_produk"
                        name="nama_produk"
                        maxlength="100"
                        value="<?= e($old['nama_produk'] ?? '') ?>"
                        placeholder="Masukkan nama produk"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label for="harga" class="form-label">
                        Harga
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        id="harga"
                        name="harga"
                        min="0"
                        step="1"
                        value="<?= e($old['harga'] ?? '') ?>"
                        placeholder="Masukkan harga produk"
                        required
                    >

                </div>

                <div class="mb-4">

                    <label for="stok" class="form-label">
                        Stok
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        id="stok"
                        name="stok"
                        min="0"
                        step="1"
                        value="<?= e($old['stok'] ?? '') ?>"
                        placeholder="Masukkan jumlah stok"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Produk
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