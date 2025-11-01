# TODO for "Patterns BAE" Art Selling Website

## Project Setup
- [x] Create project directory structure (/user, /admin, /includes, /assets, /uploads)
- [x] Create basic files (index.php, config.php)

## Database Setup
- [x] Design MySQL schema (users, products, orders, etc.)
- [x] Create config.php with database connection

## User Authentication
- [x] Implement login/register/logout pages
- [x] Add session management and password hashing
- [x] Create user profile pages

## Product Management
- [x] Build product listing page with search/filter
- [x] Create product detail page
- [x] Implement file upload for product images

## Cart and Checkout
- [x] Add to cart functionality with AJAX
- [x] Build cart view page
- [x] Implement checkout process
- [x] Integrate payment gateway (Razorpay/Stripe/PayPal)

## Order Management
- [x] User order history
- [ ] Admin order management

## Admin Panel
- [ ] Create admin dashboard
- [ ] Product management (add/edit/delete)
- [ ] User management
- [ ] Reports and settings
- [ ] Role-based access (Super Admin, Editor)

## UI/UX Enhancements
- [x] Integrate mdbootstrap for responsive design
- [x] Implement dark/light mode toggle
- [x] Ensure mobile-first responsiveness

## Security and Features
- [ ] Add CSRF protection
- [ ] Secure file uploads
- [ ] AJAX for dynamic interactions

## Testing and Deployment
- [ ] Test responsiveness and functionality
- [ ] Verify database connections
- [ ] Prepare for deployment

## Terminal / Quick setup commands (Windows - XAMPP)

Open XAMPP Control Panel and start Apache + MySQL, or run commands below in PowerShell / CMD.

### 1) Create project folders and basic files
```powershell
# from an elevated PowerShell or CMD
cd C:\xampp\htdocs
mkdir Website
cd Website
mkdir user admin includes assets uploads
# create basic files
type nul > index.php
type nul > config.php
```

### 2) Quick config.php starter (edit with your editor)
```php
<?php
// config.php - add DB values and basic PDO connection
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'partten_bae');
define('DB_USER', 'partten_user');
define('DB_PASS', 'change_this_password');
// ...add secure connection code here...
```

### 3) Create database and user (MySQL via CLI)
```bash
# run in Git Bash or MySQL client; or use phpMyAdmin
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS partten_bae CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p -e "CREATE USER IF NOT EXISTS 'partten_user'@'localhost' IDENTIFIED BY 'change_this_password';"
mysql -u root -p -e "GRANT ALL PRIVILEGES ON partten_bae.* TO 'partten_user'@'localhost'; FLUSH PRIVILEGES;"
```

### 4) Optional: initialize git and ignore uploads/config secrets
```bash
git init
echo "/uploads/" > .gitignore
echo "config.php" >> .gitignore
```

### 5) Notes / next steps
- Secure config.php (do not commit credentials).
- Use phpMyAdmin (http://localhost/phpmyadmin/) to inspect DB or import schema.
- Add CSRF tokens, password hashing (password_hash), and validate file uploads before enabling production.

