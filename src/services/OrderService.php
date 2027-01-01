<?php
// Logic tier (Lab 5): turns the cart into an order inside ONE transaction.
class OrderService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // $cart is [product_id => quantity]. Returns the new order_id.
    // If anything fails, nothing is saved.
    public function placeOrder(int $userId, array $cart): int
    {
        if (empty($cart)) {
            throw new RuntimeException('Your cart is empty.');
        }
        ksort($cart);   // always lock products in the same order

        try {
            $this->pdo->beginTransaction();

            // 1. Create the order (the total is filled in at the end)
            $this->pdo->prepare(
                "INSERT INTO orders (user_id, total_amount, status) VALUES (?, 0, 'Pending')"
            )->execute([$userId]);
            $orderId = (int)$this->pdo->lastInsertId();

            // FOR UPDATE locks the row, so two buyers cannot take the same last item
            $find   = $this->pdo->prepare("SELECT name, price, stock FROM products WHERE product_id = ? FOR UPDATE");
            $line   = $this->pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
            $reduce = $this->pdo->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");

            $total = 0;
            foreach ($cart as $productId => $qty) {
                $find->execute([$productId]);
                $p = $find->fetch();

                if (!$p) {
                    throw new RuntimeException('A product in your cart no longer exists.');
                }
                if ($qty < 1 || $qty > $p['stock']) {
                    throw new RuntimeException("Not enough stock for {$p['name']} (only {$p['stock']} left).");
                }

                // 2. Save the line, 3. reduce the stock
                $line->execute([$orderId, $productId, $qty, $p['price']]);
                $reduce->execute([$qty, $productId]);
                $total += $p['price'] * $qty;
            }

            // 4. Save the total, then make everything permanent
            $this->pdo->prepare("UPDATE orders SET total_amount = ? WHERE order_id = ?")
                      ->execute([$total, $orderId]);
            $this->pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();   // undo the order, the lines and the stock changes
            }
            throw $e;
        }
    }

    // Lines of one order, only if it belongs to this user
    public function getOrderLines(int $orderId, int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.name, i.quantity, i.unit_price, o.total_amount, o.status
             FROM orders o
             JOIN order_items i ON i.order_id = o.order_id
             JOIN products p    ON p.product_id = i.product_id
             WHERE o.order_id = ? AND o.user_id = ?"
        );
        $stmt->execute([$orderId, $userId]);
        return $stmt->fetchAll();
    }
}