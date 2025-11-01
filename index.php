<?php
require_once 'includes/config.php';

// Fetch featured products from database
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 'active' ORDER BY p.created_at DESC LIMIT 6");
$featured_products = $stmt->fetchAll();

// Fetch testimonials
$stmt = $pdo->query("SELECT t.*, u.name as user_name FROM testimonials t LEFT JOIN users u ON t.user_id = u.id WHERE t.status = 'approved' ORDER BY t.created_at DESC LIMIT 3");
$testimonials = $stmt->fetchAll();

// Fetch FAQ
$stmt = $pdo->query("SELECT * FROM faq WHERE status = 'active' ORDER BY order_index ASC LIMIT 5");
$faqs = $stmt->fetchAll();

// Track page view
$stmt = $pdo->prepare("INSERT INTO analytics (event_type, page_url, ip_address, user_agent) VALUES (?, ?, ?, ?)");
$stmt->execute(['page_view', '/index.php', $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(get_setting_value('site_name', 'Patterns BAE')); ?></title>
    <meta name="description" content="Discover and purchase unique custom art pieces. Professional digital art, custom portraits, logo design, and more.">
    <meta name="keywords" content="custom art, digital art, portraits, logo design, illustrations">
    
    <!-- MDBootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo bin2hex(random_bytes(32)); ?>">
</head>
<body>
    <!-- Enhanced Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-palette me-2"></i><?php echo htmlspecialchars(get_setting_value('site_name', 'Patterns BAE')); ?>
            </a>
            <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user/products.php">
                            <i class="fas fa-store me-1"></i>Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user/cart.php">
                            <i class="fas fa-shopping-cart me-1"></i>Cart
                            <span class="badge bg-primary cart-count" style="display: none;">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faq">
                            <i class="fas fa-question-circle me-1"></i>FAQ
                        </a>
                    </li>
                    <?php if (is_admin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/index.php">
                            <i class="fas fa-cog me-1"></i>Admin
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <button id="darkModeToggle" class="btn btn-outline-secondary me-2" title="Toggle Dark Mode">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-mdb-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="user/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="user/orders.php"><i class="fas fa-shopping-bag me-2"></i>Orders</a></li>
                                <li><a class="dropdown-item" href="user/wishlist.php"><i class="fas fa-heart me-2"></i>Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="user/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="user/login.php">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary ms-2" href="user/signup.php">
                                <i class="fas fa-user-plus me-1"></i>Sign Up
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Enhanced Mobile Bottom Navigation -->
    <nav class="bottom-nav d-lg-none fixed-bottom">
        <div class="container-fluid">
            <div class="row text-center">
                <div class="col">
                    <a href="index.php" class="text-decoration-none">
                        <i class="fas fa-home"></i><br><small>Home</small>
                    </a>
                </div>
                <div class="col">
                    <a href="user/products.php" class="text-decoration-none">
                        <i class="fas fa-store"></i><br><small>Products</small>
                    </a>
                </div>
                <div class="col">
                    <a href="user/cart.php" class="text-decoration-none position-relative">
                        <i class="fas fa-shopping-cart"></i><br><small>Cart</small>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count" style="display: none;">0</span>
                    </a>
                </div>
                <div class="col">
                    <a href="<?php echo is_logged_in() ? 'user/profile.php' : 'user/login.php'; ?>" class="text-decoration-none">
                        <i class="fas fa-user"></i><br><small><?php echo is_logged_in() ? 'Profile' : 'Login'; ?></small>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Enhanced Hero Section -->
    <div class="hero-section text-white">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6 hero-content">
                    <h1 class="display-4 fw-bold mb-4">
                        Welcome to <span class="text-gradient"><?php echo htmlspecialchars(get_setting_value('site_name', 'Patterns BAE')); ?></span>
                    </h1>
                    <p class="lead mb-4">
                        Discover and purchase unique custom art pieces from talented artists. 
                        From digital illustrations to custom portraits, find the perfect artwork for your needs.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="user/products.php" class="btn btn-light btn-lg mobile-transition">
                            <i class="fas fa-store me-2"></i>Explore Products
                        </a>
                        <a href="#featured" class="btn btn-outline-light btn-lg mobile-transition">
                            <i class="fas fa-star me-2"></i>Featured Art
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="hero-image">
                        <i class="fas fa-palette" style="font-size: 15rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Products Section -->
    <section id="featured" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Featured Artwork</h2>
                <p class="lead text-muted">Discover our most popular and trending custom art pieces</p>
            </div>
            
            <?php if (empty($featured_products)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-palette fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No products available yet</h4>
                    <p class="text-muted">Check back soon for amazing custom artwork!</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($featured_products as $product): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 product-card shadow-soft">
                                <div class="position-relative">
                                    <img src="<?php echo $product['image'] ? 'uploads/' . htmlspecialchars($product['image']) : 'assets/images/placeholder.jpg'; ?>" 
                                         class="card-img-top" 
                                         alt="<?php echo htmlspecialchars($product['title']); ?>"
                                         loading="lazy">
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <button class="btn btn-light rounded-circle wishlist-btn" onclick="addToWishlist(<?php echo $product['id']; ?>, this)" title="Add to Wishlist" style="width: 2.5rem; height: 2.5rem; padding: 0; display: flex; align-items: center; justify-content: center;">
                                            <i class="far fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="mb-2">
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($product['category_name'] ?? 'Art'); ?></span>
                                    </div>
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['title']); ?></h5>
                                    <p class="card-text text-muted small">
                                        <?php echo htmlspecialchars(substr($product['description'] ?? '', 0, 100)); ?>
                                        <?php if (strlen($product['description'] ?? '') > 100): ?>...<?php endif; ?>
                                    </p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="product-price">₹<?php echo number_format($product['price'], 2); ?></span>
                                            <div class="product-rating">
                                                <i class="fas fa-star star"></i>
                                                <i class="fas fa-star star"></i>
                                                <i class="fas fa-star star"></i>
                                                <i class="fas fa-star star"></i>
                                                <i class="far fa-star star"></i>
                                                <small class="text-muted ms-1">(4.0)</small>
                                            </div>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <a href="user/product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary">
                                                <i class="fas fa-eye me-2"></i>View Details
                                            </a>
                                            <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>, this)">
                                                <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-center mt-5">
                    <a href="user/products.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-store me-2"></i>View All Products
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Testimonials Section -->
    <?php if (!empty($testimonials)): ?>
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">What Our Customers Say</h2>
                <p class="lead text-muted">Real feedback from satisfied customers</p>
            </div>
            
            <div class="row">
                <?php foreach ($testimonials as $testimonial): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-soft">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star star <?php echo $i <= $testimonial['rating'] ? '' : 'text-muted'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="card-text fst-italic">"<?php echo htmlspecialchars($testimonial['comment']); ?>"</p>
                                <div class="mt-auto">
                                    <h6 class="card-title mb-0"><?php echo htmlspecialchars($testimonial['user_name']); ?></h6>
                                    <small class="text-muted">Verified Customer</small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- FAQ Section -->
    <section id="faq" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Frequently Asked Questions</h2>
                <p class="lead text-muted">Find answers to common questions about our services</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <?php foreach ($faqs as $index => $faq): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faqHeading<?php echo $index; ?>">
                                    <button class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?>" 
                                            type="button" 
                                            data-mdb-toggle="collapse" 
                                            data-mdb-target="#faqCollapse<?php echo $index; ?>"
                                            aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                                            aria-controls="faqCollapse<?php echo $index; ?>">
                                        <?php echo htmlspecialchars($faq['question']); ?>
                                    </button>
                                </h2>
                                <div id="faqCollapse<?php echo $index; ?>" 
                                     class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>"
                                     aria-labelledby="faqHeading<?php echo $index; ?>" 
                                     data-mdb-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <?php echo htmlspecialchars($faq['answer']); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-2">Stay Updated</h3>
                    <p class="mb-0">Subscribe to our newsletter for the latest art releases and exclusive offers.</p>
                </div>
                <div class="col-lg-6">
                    <form class="d-flex gap-2" id="newsletterForm">
                        <input type="email" class="form-control" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-light">
                            <i class="fas fa-paper-plane me-2"></i>Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-palette me-2"></i><?php echo htmlspecialchars(get_setting_value('site_name', 'Patterns BAE')); ?>
                    </h5>
                    <p class="text-muted">
                        Your premier destination for custom digital art. We connect talented artists with customers 
                        who appreciate unique, personalized artwork.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="user/products.php" class="text-muted text-decoration-none">Products</a></li>
                        <li><a href="#featured" class="text-muted text-decoration-none">Featured</a></li>
                        <li><a href="#faq" class="text-muted text-decoration-none">FAQ</a></li>
                        <li><a href="user/contact.php" class="text-muted text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Account</h6>
                    <ul class="list-unstyled">
                        <li><a href="user/login.php" class="text-muted text-decoration-none">Login</a></li>
                        <li><a href="user/signup.php" class="text-muted text-decoration-none">Sign Up</a></li>
                        <li><a href="user/profile.php" class="text-muted text-decoration-none">Profile</a></li>
                        <li><a href="user/orders.php" class="text-muted text-decoration-none">Orders</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h6 class="fw-bold mb-3">Contact Info</h6>
                    <ul class="list-unstyled text-muted">
                        <li><i class="fas fa-envelope me-2"></i>admin@parttenbae.com</li>
                        <li><i class="fas fa-phone me-2"></i>+1-234-567-8900</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i>123 Art Street, Creative City</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">&copy; 2023 <?php echo htmlspecialchars(get_setting_value('site_name', 'Patterns BAE')); ?>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-muted text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-muted text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- MDBootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>
</html>

