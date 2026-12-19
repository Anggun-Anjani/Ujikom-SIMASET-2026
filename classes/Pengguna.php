<?php

declare(strict_types=1);

class Pengguna
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Mengambil seluruh data pengguna
    public function getAll(): array
    {
        $sql = "SELECT * FROM pengguna ORDER BY id_pengguna ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil data pengguna berdasarkan ID
    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM pengguna WHERE id_pengguna = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $data = $stmt->fetch();

        return $data ?: null;
    }

    // Menambahkan pengguna baru
    public function create(string $nama, string $email): int
    {
        $sql = "INSERT INTO pengguna (nama, email)
                VALUES (:nama, :email)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'nama'  => $nama,
            'email' => $email
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // Mengubah data pengguna
    public function update(
        int $id,
        string $nama,
        string $email
    ): bool {
        if ($this->getById($id) === null) {
            return false;
        }

        $sql = "UPDATE pengguna
                SET nama = :nama, email = :email
                WHERE id_pengguna = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id'    => $id,
            'nama'  => $nama,
            'email' => $email
        ]);
    }

public function delete(int $id): bool
{
    $sql = "DELETE FROM pengguna WHERE id_pengguna = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    $berhasil = $stmt->rowCount() > 0;

    if ($berhasil) {
        $total = (int) $this->pdo
            ->query("SELECT COUNT(*) FROM pengguna")
            ->fetchColumn();

        if ($total === 0) {
            $this->pdo->exec(
                "ALTER TABLE pengguna AUTO_INCREMENT = 1"
            );
        }
    }

    return $berhasil;
}
}