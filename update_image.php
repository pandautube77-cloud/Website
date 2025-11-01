<?php
require_once 'includes/config.php';

$old_image = '68eb5e3c63c51_1760255548_ChatGPT Image Oct 12, 2025, 12_14_49 PM.png';
$new_image = '68eb5e3c63c51_1760255548_ChatGPT_Image_Oct_12__2025__12_14_49_PM.png';

$stmt = $pdo->prepare("UPDATE products SET image = ? WHERE image = ?");
$stmt->execute([$new_image, $old_image]);

echo "Image updated in DB.";
?>
