<?php

class ProductRepository
{
    private PDO $pdo;

   
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    public function getCategories(): array
    {
        return $this->pdo
            ->query("SELECT category_id, name FROM categories ORDER BY name")
            ->fetchAll();
    }

   
    public function getProducts(int $categoryId = 0, string $search = ''): array
    {
        $sql = "SELECT p.product_id, p.name, p.price, p.stock, p.image ,
                       c.name AS category_name
                FROM products p
                JOIN categories c ON p.category_id = c.category_id
                WHERE (:cat = 0 OR p.category_id = :cat2)
                  AND p.name LIKE :q
                ORDER BY p.product_id";

  
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':cat',  $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':cat2', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':q',    '%' . $search . '%', PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}