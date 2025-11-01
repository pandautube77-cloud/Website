<?php
require_once 'includes/config.php';

$stmt = $pdo->prepare("UPDATE products SET image = '' WHERE id = 1");
$stmt->execute();

echo "Image set to empty.";
?>
