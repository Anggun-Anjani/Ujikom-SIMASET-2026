<?php

declare(strict_types=1);

class Produk
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Mengambil seluruh data produk
    public function getAll(): array
    {
        $sql = "SELECT * FROM produk ORDER BY id_produk DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil produk berdasarkan ID
    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM produk WHERE id_produk = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $data = $stmt->fetch();

        return $data ?: null;
    }

    // Menambahkan produk baru
    public function create(
        string $nama_produk,
        int $harga,
        int $stok
    ): int {
        $sql = "INSERT INTO produk (nama_produk, harga, stok)
                VALUES (:nama_produk, :harga, :stok)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'nama_produk' => $nama_produk,
            'harga'       => $harga,
            'stok'        => $stok
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // Mengubah data produk
    public function update(
        int $id,
        string $nama_produk,
        int $harga,
        int $stok
    ): bool {
        if ($this->getById($id) === null) {
            return false;
        }

        $sql = "UPDATE produk
                SET nama_produk = :nama_produk,
                    harga = :harga,
                    stok = :stok
                WHERE id_produk = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id'          => $id,
            'nama_produk' => $nama_produk,
            'harga'       => $harga,
            'stok'        => $stok
        ]);
    }

    // Menghapus produk
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM produk WHERE id_produk = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
