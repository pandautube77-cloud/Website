<?php
require_once 'includes/config.php';

$stmt = $pdo->query("SELECT id, title, image FROM products LIMIT 5");
$products = $stmt->fetchAll();

echo "Products:\n";
foreach ($products as $product) {
    echo "ID: {$product['id']}, Title: {$product['title']}, Image: {$product['image']}\n";
}
?>
