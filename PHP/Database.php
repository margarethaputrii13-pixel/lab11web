<?php
class Database {
    private PDO $pdo;

 public function __construct(array $config) {
        $host    = $config['host'] ?? 'localhost';
        $dbname  = $config['dbname'] ?? $config['db_name'] ?? 'latihan_oop';
        $charset = $config['charset'] ?? 'utf8mb4';
        $user    = $config['user'] ?? $config['username'] ?? 'root';
        $pass    = $config['pass'] ?? $config['password'] ?? '';

        $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";
        $this->pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function getAllArtikel(): array {
        $stmt = $this->pdo->query("SELECT * FROM artikel ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getArtikelById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM artikel WHERE id = :id");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function insertArtikel(array $data): int {
        $sql = "INSERT INTO artikel (judul, kategori, status, tag, isi)
                VALUES (:judul, :kategori, :status, :tag, :isi)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
        return (int)$this->pdo->lastInsertId();
    }

    public function updateArtikel(int $id, array $data): bool {
        $data[":id"] = $id;
        $sql = "UPDATE artikel
                SET judul = :judul, kategori = :kategori, status = :status, tag = :tag, isi = :isi
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function deleteArtikel(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM artikel WHERE id = :id");
        return $stmt->execute([":id" => $id]);
    }
    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nama, email, password_hash, role FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        $role = 'user';
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (nama, email, password_hash, role) VALUES (:nama, :email, :password_hash, :role)'
        );

        return $stmt->execute([
            ':nama'          => $nama,
            ':email'         => $email,
            ':password_hash' => $passwordHash,
            ':role'          => $role,
        ]);
    }
}