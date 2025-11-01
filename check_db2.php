<?php
require_once 'includes/config.php';

$stmt = $pdo->query("SELECT id, title, image, status FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $product) {
    echo "ID: {$product['id']}, Title: {$product['title']}, Image: {$product['image']}, Status: {$product['status']}\n";
}
?>
