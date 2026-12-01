<?php
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/Repositories/ProductRepository.php';

$repo = new ProductRepository($pdo);

echo "<h3>Categories</h3><pre>";
print_r($repo->getCategories());

echo "</pre><h3>All products</h3><pre>";
print_r($repo->getProducts());

echo "</pre><h3>Category 2 only</h3><pre>";
print_r($repo->getProducts(2));

echo "</pre><h3>Search 'shirt'</h3><pre>";
print_r($repo->getProducts(0, 'shirt'));