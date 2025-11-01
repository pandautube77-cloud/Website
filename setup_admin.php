<?php
require_once 'includes/config.php';

// Create admin user
$admin_email = 'admin@parttenbae.com';
$admin_password = 'admin123';
$admin_name = 'Admin User';

echo "<h2><?php echo htmlspecialchars(get_setting_value('site_name', 'Patterns BAE')); ?> - Setup</h2>";

try {
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$admin_email]);

    if ($stmt->fetch()) {
        echo "<div style='color: green; padding: 10px; border: 1px solid green; margin: 10px 0;'>";
        echo "✅ Admin user already exists!<br>";
        echo "📧 Email: $admin_email<br>";
        echo "🔑 Password: $admin_password<br>";
        echo "</div>";
    } else {
        // Create admin user
        $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'admin', 'active')");
        
        if ($stmt->execute([$admin_name, $admin_email, $hashed_password])) {
            echo "<div style='color: green; padding: 10px; border: 1px solid green; margin: 10px 0;'>";
            echo "✅ Admin user created successfully!<br>";
            echo "📧 Email: $admin_email<br>";
            echo "🔑 Password: $admin_password<br>";
            echo "</div>";
        } else {
            echo "<div style='color: red; padding: 10px; border: 1px solid red; margin: 10px 0;'>";
            echo "❌ Failed to create admin user.";
            echo "</div>";
        }
    }
    
    // Test database connection
    echo "<div style='color: blue; padding: 10px; border: 1px solid blue; margin: 10px 0;'>";
    echo "🔗 Database connection: ✅ Working<br>";
    echo "📊 Database: " . DB_NAME . "<br>";
    echo "🖥️ Host: " . DB_HOST . "<br>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='color: red; padding: 10px; border: 1px solid red; margin: 10px 0;'>";
    echo "❌ Error: " . $e->getMessage();
    echo "</div>";
}

echo "<div style='margin: 20px 0;'>";
echo "<a href='admin/login.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>🔐 Admin Login</a>";
echo "<a href='index.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🏠 Home Page</a>";
echo "</div>";

echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
echo "<h3>📋 Next Steps:</h3>";
echo "<ol>";
echo "<li>Import <code>database.sql</code> if you haven't already</li>";
echo "<li>Import <code>sample_data.sql</code> for sample products and data</li>";
echo "<li>Update <code>includes/config.php</code> with your database settings</li>";
echo "<li>Visit the admin panel to manage your website</li>";
echo "<li>Add your own products and customize the site</li>";
echo "</ol>";
echo "</div>";
?>

