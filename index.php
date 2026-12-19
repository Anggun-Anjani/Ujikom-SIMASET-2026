<?php

declare(strict_types=1);
session_start();

// Memanggil konfigurasi database dan class
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/Pengguna.php';
require_once __DIR__ . '/classes/Produk.php';

// Membuat objek
$pengguna = new Pengguna($pdo);
$produk = new Produk($pdo);

// Mengambil seluruh data
$dataPengguna = $pengguna->getAll();
$dataProduk = $produk->getAll();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Fungsi untuk mengamankan output HTML
function e(string|int $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIMASET - Sistem Manajemen Data</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #1e293b;
        }

        .navbar-brand {
            font-weight: bold;
            color: white;
        }

        .main-container {
            padding-top: 35px;
            padding-bottom: 50px;
        }

        .section-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .section-title {
            font-weight: 600;
            color: #1e293b;
        }

        .table thead th {
            background-color: #f1f5f9;
            color: #334155;
            white-space: nowrap;
        }

        .footer {
            color: #64748b;
            font-size: 13px;
        }
    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            SIMASET
        </a>

        <span class="text-white-50 small">
            Sistem Manajemen Multi-Tabel Sederhana
        </span>
    </div>
</nav>


<!-- KONTEN UTAMA -->
<div class="container main-container">

    <div class="mb-4">
        <h3 class="fw-bold">Manajemen Data</h3>

        <p class="text-secondary">
            Kelola data pengguna dan produk melalui aplikasi SIMASET.
        </p>
    </div>


    <!-- TABEL PENGGUNA -->
    <div class="card section-card mb-4">

        <div class="card-body p-4">

            
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h5 class="section-title mb-0">
                    Data Pengguna
                </h5>

                <div class="d-flex align-items-center gap-2">

                    <a href="modules/pengguna/tambah.php"
                    class="btn btn-primary btn-sm">
                        + Tambah Pengguna
                    </a>

                    <span class="badge bg-primary">
                        <?= count($dataPengguna) ?> Data
                    </span>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle">

                    <thead>
                        <tr>
                            <th width="60">No.</th>
                            <th width="80">ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    
                    
                    <tbody>

                        <?php if (empty($dataPengguna)): ?>

                            <tr>
                                <td colspan="5" class="text-center text-secondary py-3">
                                    Tidak ada data pengguna.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php $noPengguna = 1; ?>

                            <?php foreach ($dataPengguna as $row): ?>

                                <tr>
                                    <td><?= $noPengguna++ ?></td>
                                    <td><?= e($row['id_pengguna']) ?></td>
                                    <td><?= e($row['nama']) ?></td>
                                    <td><?= e($row['email']) ?></td>

                                    <td>
                                        <div class="d-flex gap-1">

                                            <a href="modules/pengguna/edit.php?id=<?= (int)$row['id_pengguna'] ?>"
                                            class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="modules/pengguna/hapus.php"
                                                method="POST"
                                                class="form-hapus">

                                                <input type="hidden"
                                                    name="id"
                                                    value="<?= (int)$row['id_pengguna'] ?>">

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>


                </table>

            </div>

        </div>

    </div>


    <!-- TABEL PRODUK -->
    <div class="card section-card mb-4">

        <div class="card-body p-4">

            
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h5 class="section-title mb-0">
                    Data Produk
                </h5>

                <div class="d-flex align-items-center gap-2">

                    <a href="modules/produk/tambah.php"
                    class="btn btn-success btn-sm">
                        + Tambah Produk
                    </a>

                    <span class="badge bg-success">
                        <?= count($dataProduk) ?> Data
                    </span>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle">

                    <thead>
                        <tr>
                            <th width="60">No.</th>
                            <th width="80">ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    
                    
                    <tbody>

                        <?php if (empty($dataProduk)): ?>

                            <tr>
                                <td colspan="6" class="text-center text-secondary py-3">
                                    Tidak ada data produk.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php $noProduk = 1; ?>

                            <?php foreach ($dataProduk as $row): ?>

                                <tr>
                                    <td><?= $noProduk++ ?></td>
                                    <td><?= e($row['id_produk']) ?></td>
                                    <td><?= e($row['nama_produk']) ?></td>

                                    <td>
                                        Rp <?= number_format((int)$row['harga'], 0, ',', '.') ?>
                                    </td>

                                    <td><?= e($row['stok']) ?></td>

                                    <td>
                                        <div class="d-flex gap-1">

                                            <a href="modules/produk/edit.php?id=<?= (int)$row['id_produk'] ?>"
                                            class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="modules/produk/hapus.php"
                                                method="POST"
                                                class="form-hapus-produk">

                                                <input type="hidden"
                                                    name="id"
                                                    value="<?= (int)$row['id_produk'] ?>">

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <div class="text-center footer mt-5">
        SIMASET &copy; <?= date('Y') ?> |
        Sistem Manajemen Multi-Tabel Sederhana
    </div>

</div>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 -->

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Konfirmasi sebelum menghapus data pengguna
document.querySelectorAll('.form-hapus').forEach(form => {

    form.addEventListener('submit', function(event) {

        event.preventDefault();

        Swal.fire({
            title: 'Hapus Data Pengguna?',
            text: 'Data pengguna yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });

});

// Konfirmasi sebelum menghapus data produk
document.querySelectorAll('.form-hapus-produk').forEach(form => {

    form.addEventListener('submit', function(event) {

        event.preventDefault();

        Swal.fire({
            title: 'Hapus Data Produk?',
            text: 'Data produk yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });

});

</script>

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