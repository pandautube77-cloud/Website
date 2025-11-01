<?php
require_once 'includes/config.php';

$valid_image = '68ea59490820f_1760188745_krishna.jpg';

$stmt = $pdo->prepare("UPDATE products SET image = ? WHERE id = 1");
$stmt->execute([$valid_image]);

echo "Product image updated to: $valid_image";
?>
