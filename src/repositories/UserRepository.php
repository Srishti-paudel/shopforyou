<?php
// Data tier: all SQL for the users table.
class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // One user by email, or null when there is none
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    // Save a new user. $passwordHash must already be hashed. Returns the new user_id.
    public function create(string $username, string $email, string $passwordHash, string $role = 'customer'): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users (username, email, password_hash, role)
             VALUES (:username, :email, :hash, :role)"
        );
        $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':hash'     => $passwordHash,
            ':role'     => $role,
        ]);
        return (int)$this->pdo->lastInsertId();
    }
}