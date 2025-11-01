<?php
require_once 'includes/config.php';

$new_image = '68eb5f2f3eee3_1760255791_ChatGPT_Image_Oct_12__2025__12_14_49_PM.svg';

$stmt = $pdo->prepare("UPDATE products SET image = ? WHERE id = 1");
$stmt->execute([$new_image]);

echo "Image updated to SVG.";
?>
