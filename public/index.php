<?php
// Landing Page - Public Entry Point
// Session is initialized in function.php via start_secure_session()
require_once '../function.php';

header('X-UA-Compatible: IE=edge');
header('X-Content-Type-Options: nosniff');

require_once '../Controller/publicProductController.php';

// Get featured products for landing page
$productController = new PublicProductController();
$featuredResult = $productController->getPaginatedProducts(1, 6);
$featuredProducts = $featuredResult['success'] ? $featuredResult['data'] : [];

$categoriesResult = $productController->getAllCategories();
$categories = $categoriesResult['success'] ? $categoriesResult['data'] : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Chef Jose - Premium POS System for Restaurants & Cafes. Discover our finest menu items and beverages.">
    <meta name="keywords" content="restaurant, cafe, menu, drinks, food, POS system">
    <meta name="author" content="Chef Jose">
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="Chef Jose - Premium Restaurant POS">
    <meta property="og:description" content="Discover our finest menu items and beverages at Chef Jose">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?>">
    <meta property="og:image" content="<?php echo isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?>/image/logo.png">
    
    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Chef Jose - Premium Restaurant POS">
    <meta name="twitter:description" content="Discover our finest menu items and beverages">
    
    <meta name="theme-color" content="#8B4513">
    <meta name="msapplication-TileColor" content="#8B4513">
    
    <title>Chef Jose - Premium Restaurant Management System</title>
    <link rel="canonical" href="<?php echo isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?>/public/index.php">
    
    <link rel="stylesheet" href="resources/landing.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="resources/fontawesome-free-5.15.4-web/css/all.css?v=<?php echo time(); ?>">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <img src="image/logo.png" alt="Chef Jose Logo" class="logo-img">
                <span>Chef Jose</span>
            </div>
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link active">Home</a></li>
                <li><a href="products.php" class="nav-link">Products</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
                <li><a href="login.php" class="nav-link btn-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Welcome to Chef Jose</h1>
            <p>Premium Restaurant & Cafe Management System</p>
            <p class="hero-subtitle">Discover our exceptional menu and premium beverages</p>
            <a href="products.php" class="btn btn-primary">View Products</a>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="featured-section">
        <div class="container">
            <h2>Featured Menu Items</h2>
            <p class="section-subtitle">Taste our finest selections</p>
            
            <div class="products-grid">
                <?php if (!empty($featuredProducts)): ?>
                    <?php foreach ($featuredProducts as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <i class="fas fa-coffee"></i>
                            </div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="category"><?php echo htmlspecialchars($product['category_name'] ?? 'Menu Item'); ?></p>
                                <p class="price">₱<?php echo number_format($product['price'], 2); ?></p>
                                <span class="badge available">Available</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-products">Menu items coming soon...</p>
                <?php endif; ?>
            </div>
            
            <div class="section-footer">
                <a href="products.php" class="btn btn-secondary">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2>Our Categories</h2>
            <div class="categories-grid">
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <a href="products.php?category=<?php echo urlencode($category['category_id']); ?>" class="category-card">
                            <i class="fas fa-list"></i>
                            <span><?php echo htmlspecialchars($category['category_name']); ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Experience Excellence?</h2>
            <p>Join us for an exceptional dining experience</p>
            <a href="products.php" class="btn btn-primary">Explore Menu</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>Chef Jose</h4>
                <p>Premium Restaurant & Cafe Management System</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact</h4>
                <p>Email: info@chefJose.com</p>
                <p>Phone: +63-XXX-XXXX</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Chef Jose. All rights reserved.</p>
        </div>
    </footer>

    <script src="resources/landing.js?v=<?php echo time(); ?>"></script>
</body>
</html>
