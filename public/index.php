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
    <meta name="description" content="St Rocks Coffee House - Your cozy haven for quality coffee, friendly service, and relaxation in Malaybalay City, Bukidnon.">
    <meta name="keywords" content="coffee house, cafe, coffee, drinks, cozy atmosphere, Malaybalay">
    <meta name="author" content="St Rocks Coffee House">
    <meta property="og:title" content="St Rocks Coffee House - Quality Coffee, Cozy Atmosphere">
    <meta property="og:description" content="Experience quality coffee and a welcoming atmosphere at St Rocks Coffee House">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#1a1a1a">
    <title>St Rocks Coffee House - Quality Coffee & Cozy Café</title>
    <link rel="icon" href="../image/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="resources/landing.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../resources/fontawesome-free-5.15.4-web/css/all.css?v=<?php echo time(); ?>">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <img src="resources/logoround.png" alt="St Rocks Coffee House" class="logo-img">
                <span class="brand-name">ST ROCKS COFFEE HOUSE</span>
            </div>
            <div class="nav-toggle" id="navToggle">
                <span></span><span></span><span></span>
            </div>
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link active">Home</a></li>
                <li><a href="products.php" class="nav-link">Menu</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
                <li><a href="find-us.php" class="nav-link">Find Us</a></li>
                <li><a href="../index.php" class="nav-link nav-login"> <?php echo isset($_SESSION['userName']) ? 'Cashier' : 'Login'; ?></a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero" data-status="closed">
        <div class="sched-live">
            <div class="circleCont">
                <p class="circle"></p>
                <div class="oph">
                    <p>Open Hours</p> <i class="fas fa-chevron-right"></i>
                </div>
            </div>
            <div class="hrs hidden">
                <div class="headHrs">
                    <h4 id="hrsStatus">Open Today Until:</h4>
                    <p class="until" id="untilTime">8:00 PM</p>
                </div>
                <p id="mtth">Monday - Thursday: 10:00 AM - 9:00 PM</p>
                <p id="fns">Friday & Sunday: 10:00 AM - 8:00 PM</p>
                <p id="strd">Saturday: 2:00 PM - 8:30 PM</p>
                <a href="https://www.facebook.com/STROCKSCOFFEE/" target="_blank" class="fb-link" id="fbLink">
                    <i class="fab fa-facebook"></i> Check Our Updates
                </a>
            </div>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <img src="resources/hty.png" alt="">
            <div id="isopen" class="op">
                <p>We are open today</p>
            </div>
            <h1 class="hero-title">St Rocks Coffee House</h1>
            <p class="hero-subtitle">Experience rich, bold coffee and a relaxing atmosphere in our cozy café</p>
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
                <h2>Our Specialty Drinks</h2>
                <p>Carefully crafted coffee and refreshments for the perfect café experience</p>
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
                <h2>Browse Our Café Menu</h2>
                <p>Discover our range of premium drinks and treats</p>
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
            <h2>Your Cozy Escape Awaits</h2>
            <p>Every cup is made with care and passion</p>
            <a href="products.php" class="btn btn-primary btn-lg">View Our Menu</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>St Rocks Coffee House</h4>
                <p>Quality coffee, friendly service, and a relaxing atmosphere</p>
            </div>
            <div class="footer-section">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Menu</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="find-us.php">Find Us</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Location</h4>
                <p>Barangay 2, Magsaysay St</p>
                <p>Malaybalay City, Bukidnon</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 St Rocks Coffee House. All rights reserved.</p>
        </div>
    </footer>

    <script src="resources/landing.js?v=<?php echo time(); ?>"></script>
</body>

</html>