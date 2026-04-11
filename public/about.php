<?php
// About Page
require_once '../function.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="About St Rocks Coffee House - A cozy haven for quality coffee, friendly service, and relaxation in Malaybalay City, Bukidnon.">
    <meta name="keywords" content="about, coffee house, cafe, Malaybalay, quality coffee">
    <meta name="author" content="St Rocks Coffee House">

    <!-- Open Graph -->
    <meta property="og:title" content="About St Rocks Coffee House">
    <meta property="og:description" content="Discover the story behind St Rocks Coffee House">
    <meta property="og:type" content="website">

    <title>About Us - St Rocks Coffee House</title>
    <link rel="icon" href="../image/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="<?php echo isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?>/public/about.php">

    <link rel="stylesheet" href="resources/about.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="resources/fontawesome-free-5.15.4-web/css/all.css?v=<?php echo time(); ?>">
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
                <li><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="products.php" class="nav-link">Menu</a></li>
                <li><a href="about.php" class="nav-link active">About</a></li>
                <li><a href="find-us.php" class="nav-link">Find Us</a></li>
                <li><a href="../index.php" class="nav-link nav-login"> <?php echo isset($_SESSION['userName']) ? 'Cashier' : 'Login'; ?></a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <h1>About St Rocks Coffee House</h1>
        <p>A cozy haven for quality coffee and community</p>
    </div>
    <style>
        .about-image {
            display: flex;
            justify-content: center;
            position: relative;
            margin-bottom: 2rem;
        }

        .about-image img {
            border-radius: 3rem;
            height: 18rem;
            animation: enter .5s ease-in;

        }

        .about-image img:nth-child(1) {
            transform: translateX(-10rem) rotate(-10deg);
            position: absolute;
            z-index: 1;
        }

        .about-image img:nth-child(2) {
            position: relative;
            z-index: 2;
        }

        .about-image img:nth-child(3) {
            position: absolute;
            transform: translateX(10rem) rotate(10deg);
            z-index: 3;
        }

        .about-image img:nth-child(1):hover {
            transform: translateX(-10rem) rotate(0) scale(1.1);
        }

        .about-image img:nth-child(2):hover {
            transform: translateX(0) rotate(0) scale(1.1);
        }

        .about-image img:nth-child(3):hover {
            transform: translateX(10rem) rotate(0) scale(1.1);
        }

        .about-image img:hover {
            transition: .3s;
            z-index: 4;
            cursor: pointer;
        }

        @keyframes enter {
            from {
                transform: unset;
            }
        }

        @media screen and (max-width: 630px) {
           .about-image img {
                height: 17rem;
            }
            .about-image img:nth-child(1) {
                transform: translateX(-7rem) rotate(-10deg);
                position: absolute;
                z-index: 1;
            }

            .about-image img:nth-child(2) {
                position: relative;
                z-index: 2;
            }

            .about-image img:nth-child(3) {
                position: absolute;
                transform: translateX(7rem) rotate(10deg);
                z-index: 3;
            }

            .about-image img:nth-child(1):hover {
                transform: translateX(-7rem) rotate(0) scale(1.1);
            }

            .about-image img:nth-child(2):hover {
                transform: translateX(0) rotate(0) scale(1.1);
            }

            .about-image img:nth-child(3):hover {
                transform: translateX(7rem) rotate(0) scale(1.1);
            }

        }

        @media screen and (min-width: 630px) {
            .about-image img {
                height: 20rem;
            }

        }

        @media screen and (min-width: 900px) {
            .about-image img {
                height: 22rem;
            }

        }
    </style>
    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <div class="about-image">
                        <img src="resources/about.jpg" alt="">
                        <img src="resources/about2.jpg" alt="">
                        <img src="resources/about3.jpg" alt="">
                    </div>
                    <h2>Our Story</h2>
                    <p>St Rocks Coffee House is more than just a café—it's a community gathering place. We believe in the power of quality coffee, friendly service, and a welcoming atmosphere to create lasting memories.</p>
                    <p>Nestled in the heart of Malaybalay, our cozy coffee house is known for its rich, bold coffee sourced from the finest beans, paired with affordable prices and a relaxing environment where customers can unwind, connect, and simply be themselves.</p>
                </div>
                <div class="about-features">
                    <h2>Why St Rocks Coffee House?</h2>
                    <ul class="features-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Quality Coffee</h4>
                                <p>Premium beans carefully selected and expertly brewed</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Friendly Service</h4>
                                <p>Warm hospitality and genuine connections with our customers</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Cozy Atmosphere</h4>
                                <p>A relaxing space to unwind, work, or catch up with friends</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Affordable Prices</h4>
                                <p>Quality coffee and treats without breaking the bank</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Community Focused</h4>
                                <p>A gathering place for locals and visitors alike</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <h4>Chill Vibes</h4>
                                <p>A hidden gem where everyone feels at home</p>
                            </div>
                        </li>
                    </ul>
                </div>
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
                    <h3>Quality</h3>
                    <p>We never compromise on the quality of our coffee and service</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-heart"></i>
                    <h3>Warmth</h3>
                    <p>Every customer is treated like family, with genuine care and hospitality</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-user-friends"></i>
                    <h3>Community</h3>
                    <p>We're a gathering place where people connect and create memories</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-leaf"></i>
                    <h3>Sustainability</h3>
                    <p>We care for our planet through responsible sourcing and practices</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Visit St Rocks Coffee House Today</h2>
            <p>Experience quality coffee and a relaxing atmosphere in Malaybalay</p>
            <a href="find-us.php" class="btn btn-primary">Find Us</a>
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
                <h4>Quick Links</h4>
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

    <script src="resources/about.js?v=<?php echo time(); ?>"></script>
</body>

</html>