<?php
// About Page
require_once '../function.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="About Chef Jose - Premium Restaurant & Cafe Management System. Learn about our mission and values.">
    <meta name="keywords" content="about, restaurant, cafe, management system, chef, quality">
    <meta name="author" content="Chef Jose">
    
    <!-- Open Graph -->
    <meta property="og:title" content="About Chef Jose">
    <meta property="og:description" content="Learn about Chef Jose and our commitment to excellence">
    <meta property="og:type" content="website">
    
    <title>About Us - Chef Jose Restaurant & Cafe</title>
    <link rel="canonical" href="<?php echo isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?>/public/about.php">
    
    <link rel="stylesheet" href="resources/about.css?v=<?php echo time(); ?>">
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
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="products.php" class="nav-link">Menu</a></li>
                <li><a href="about.php" class="nav-link active">About</a></li>
                <li><a href="../index.php" class="nav-link nav-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <h1>About Chef Jose</h1>
        <p>Premium Restaurant Management Excellence</p>
    </div>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Our Mission</h2>
                    <p>Chef Jose is dedicated to providing the most efficient and user-friendly restaurant and cafe management system. We believe in the power of technology to streamline operations while maintaining the highest standards of quality and service excellence.</p>
                    <p>Our platform is designed with both restaurant owners and staff in mind, offering intuitive tools for inventory management, order processing, employee scheduling, and comprehensive business analytics.</p>
                </div>
                <div class="about-features">
                    <h2>Why Choose Chef Jose?</h2>
                    <ul class="features-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Comprehensive Management</h4>
                                <p>Complete solution for all your restaurant operations</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Easy to Use</h4>
                                <p>Intuitive interface designed for quick adoption</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Real-time Analytics</h4>
                                <p>Make informed decisions with live business insights</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Secure Platform</h4>
                                <p>Enterprise-level security for your business data</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Reliable Support</h4>
                                <p>Dedicated support team ready to assist you</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Scalable Solution</h4>
                                <p>Grows with your business needs</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2>Our Core Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <i class="fas fa-star"></i>
                    <h3>Excellence</h3>
                    <p>We strive for excellence in every aspect of our service and product development</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-heart"></i>
                    <h3>Customer Focus</h3>
                    <p>Your success is our success. We prioritize customer satisfaction above all</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Integrity</h3>
                    <p>We operate with transparency and integrity in all our dealings</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Innovation</h3>
                    <p>Continuously innovating to provide the best solutions for your business</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Experience Chef Jose Today</h2>
            <p>Join restaurants and cafes that trust Chef Jose for their daily operations</p>
            <a href="../index.php" class="btn btn-primary">Get Started</a>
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

    <script src="resources/about.js?v=<?php echo time(); ?>"></script>
</body>
</html>
