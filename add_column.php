<?php
require_once 'includes/config.php';

try {
    $stmt = $pdo->prepare("ALTER TABLE products ADD COLUMN photo_upload_enabled TINYINT(1) DEFAULT 0");
    $stmt->execute();
    echo "Column added successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
