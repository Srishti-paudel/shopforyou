<?php


require_once __DIR__ . '/../src/config/db.php';                    
require_once __DIR__ . '/../src/repositories/ProductRepository.php';


$repo       = new ProductRepository($pdo);
$categories = $repo->getCategories();


$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;


$search     = isset($_GET['q']) ? trim($_GET['q']) : '';

$products   = $repo->getProducts($categoryId, $search);

include_once __DIR__ . '/../src/views/Navbar.php';
?>
<link rel="stylesheet" href="assets/products.css">

<h1>Products</h1>
<p>Name: Srishti Paudel | Lab No. 2 | Roll No. 05</p>


<div class="filter_bar">
    <a href="products.php">All</a>
    <?php foreach ($categories as $c): ?>
        <a href="products.php?category=<?= (int)$c['category_id'] ?>">
            <?= htmlspecialchars($c['name']) ?>
        </a>
    <?php endforeach; ?>
</div>


<form method="get" action="products.php" class="filter_bar">
   
    <input type="hidden" name="category" value="<?= (int)$categoryId ?>">
    <input type="text" name="q" placeholder="Search products"
           value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<div class="container">
    <div class="product_container">
        <?php if (empty($products)): ?>
            <p>No products found.</p>
        <?php endif; ?>

        <?php foreach ($products as $p): ?>
            <?php include __DIR__ . '/../src/views/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
</div>

<?php
include_once __DIR__ . '/../src/views/footer.php';
?>