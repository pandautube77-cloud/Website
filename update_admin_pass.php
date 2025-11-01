<?php
require_once 'includes/config.php';

$admin_email = 'admin@patternsbae.com';
$admin_password = 'admin123';

try {
    $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ? AND role = 'admin'");
    $stmt->execute([$hashed_password, $admin_email]);
    
    echo "Admin password updated successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

