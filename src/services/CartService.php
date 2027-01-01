<?php

class CartService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;

        // A session remembers the visitor between page loads
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    // Add $qty of a product (default 1). Unknown products are ignored.
    public function add(int $productId, int $qty = 1): void
    {
        if ($qty < 1) {
            return;
        }
        $stock = $this->stockOf($productId);
        if ($stock === null || $stock < 1) {
            return;                                   // product does not exist
        }
        $current = $_SESSION['cart'][$productId] ?? 0;
        // never more than what is in stock
        $_SESSION['cart'][$productId] = min($current + $qty, $stock);
    }

    // Set the quantity of a product already in the cart. 0 or less removes it.
    public function update(int $productId, int $qty): void
    {
        if (!isset($_SESSION['cart'][$productId])) {
            return;
        }
        if ($qty < 1) {
            $this->remove($productId);
            return;
        }
        $stock = $this->stockOf($productId);
       if ($stock === null || $stock < 1)  {
            $this->remove($productId);
            return;
        }
        $_SESSION['cart'][$productId] = min($qty, $stock);
    }

    public function remove(int $productId): void
    {
        unset($_SESSION['cart'][$productId]);
    }

    public function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    // Total number of items (for the number next to "Cart" in the menu)
    public function count(): int
    {
        return array_sum($_SESSION['cart']);
    }

    // Cart lines with name, price, image, quantity and line total.
    public function getItems(): array
    {
        if (empty($_SESSION['cart'])) {
            return [];
        }

        $ids = array_keys($_SESSION['cart']);
        // one "?" per product id: WHERE product_id IN (?, ?, ?)
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt  = $this->pdo->prepare(
            "SELECT product_id, name, price, stock, image
             FROM products WHERE product_id IN ($marks)"
        );
        $stmt->execute($ids);

        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $qty = (int)$_SESSION['cart'][$row['product_id']];
            $row['quantity'] = $qty;
            $row['subtotal'] = $qty * (float)$row['price'];
            $items[]         = $row;
        }
        return $items;
    }

    // Sum of all line totals
    public function getTotal(): float
    {
        $total = 0.0;
        foreach ($this->getItems() as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    // Stock of one product, or null if it does not exist
    private function stockOf(int $productId): ?int
    {
        $stmt = $this->pdo->prepare("SELECT stock FROM products WHERE product_id = :id");
        $stmt->bindValue(':id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $stock = $stmt->fetchColumn();
        return $stock === false ? null : (int)$stock;
    }
}