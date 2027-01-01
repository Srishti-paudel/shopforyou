<?php
// Data tier: the read-only numbers and lists shown on the admin dashboard.
class AdminRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // The four numbers at the top of the dashboard
    public function counts(): array
    {
        return [
            'users'    => (int)$this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'products' => (int)$this->pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
            'orders'   => (int)$this->pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
            'revenue'  => (float)$this->pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders")->fetchColumn(),
        ];
    }

    // Newest orders first, with the customer's name
    public function recentOrders(int $limit = 10): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT o.order_id, o.total_amount, o.status, u.username
             FROM orders o JOIN users u ON u.user_id = o.user_id
             ORDER BY o.order_id DESC LIMIT :n"
        );
        $stmt->bindValue(':n', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function allUsers(): array
    {
        return $this->pdo
            ->query("SELECT user_id, username, email, role FROM users ORDER BY user_id")
            ->fetchAll();
    }
}