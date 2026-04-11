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
    <meta property="og:title" content="Chef Jose - Premium Restaurant POS">
    <meta property="og:description" content="Discover our finest menu items and beverages at Chef Jose">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#1a1a1a">
    <title>Chef Jose - Premium Restaurant Management System</title>
    
    <link rel="stylesheet" href="resources/landing.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="resources/fontawesome-free-5.15.4-web/css/all.css?v=<?php echo time(); ?>">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <img src="../image/logo.png" alt="Chef Jose" class="logo-img">
                <span class="brand-name">CHEF JOSE</span>
            </div>
            <div class="nav-toggle" id="navToggle">
                <span></span><span></span><span></span>
            </div>
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link active">Home</a></li>
                <li><a href="products.php" class="nav-link">Menu</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
                <li><a href="../index.php" class="nav-link nav-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Culinary Excellence Awaits</h1>
            <p class="hero-subtitle">Discover premium beverages and artisanal cuisine crafted with passion</p>
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-primary">Explore Menu</a>
                <a href="#featured" class="btn btn-outline">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section id="featured" class="featured-section">
        <div class="container">
            <div class="section-header">
                <h2>Featured Selection</h2>
                <p>Hand-picked beverages and dishes from our finest collections</p>
            </div>
            
            <div class="products-grid">
                <?php if (!empty($featuredProducts)): ?>
                    <?php foreach ($featuredProducts as $product): ?>
                        <div class="product-card">
                            <div class="product-image-wrapper">
                                <?php 
                                    // Try to find matching image from stockImg folder
                                    $productName = strtolower(str_replace(' ', '', $product['name']));
                                    $imagePath = "../image/stockImg/{$productName}.png";
                                    $fallbackImage = "../image/stockImg/cappuccino.png";
                                ?>
                                <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image" onerror="this.src='<?php echo $fallbackImage; ?>'">
                                <div class="product-overlay">
                                    <span class="view-label">View Details</span>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="category-badge"><?php echo htmlspecialchars($product['category_name'] ?? 'Menu Item'); ?></p>
                                <div class="product-footer">
                                    <span class="price">₱<?php echo number_format($product['price'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-products">Menu items coming soon...</p>
                <?php endif; ?>
            </div>
            
            <div class="section-cta">
                <a href="products.php" class="btn btn-primary btn-lg">View Complete Menu</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <div class="section-header">
                <h2>Shop by Category</h2>
                <p>Find exactly what you&apos;re looking for</p>
            </div>
            <div class="categories-grid">
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <a href="products.php?category=<?php echo urlencode($category['category_id']); ?>" class="category-card">
                            <div class="category-icon">
                                <i class="fas fa-list"></i>
                            </div>
                            <span><?php echo htmlspecialchars($category['category_name']); ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2>Experience Premium Quality</h2>
            <p>Every beverage is crafted with precision and passion</p>
            <a href="products.php" class="btn btn-primary btn-lg">Start Exploring</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-grid">
                <div class="footer-section">
                    <h4>Chef Jose</h4>
                    <p>Premium beverages and cuisine for the discerning palate</p>
                </div>
                <div class="footer-section">
                    <h4>Navigation</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="products.php">Menu</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="../index.php">Login</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: info@chefJose.com</p>
                    <p>Phone: +63-XXX-XXXX</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Chef Jose. All rights reserved.</p>
        </div>
    </footer>

    <script src="resources/landing.js?v=<?php echo time(); ?>"></script>
</body>
</html>
