<?php
// Find Us Page - Location and Contact Information
require_once '../function.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Visit St Rocks Coffee House in Malaybalay City, Bukidnon. Find our location, contact information, and directions.">
    <meta name="keywords" content="location, contact, coffee house, Malaybalay, directions">
    <meta name="author" content="St Rocks Coffee House">

    <!-- Open Graph -->
    <meta property="og:title" content="Find Us - St Rocks Coffee House">
    <meta property="og:description" content="Visit us at St Rocks Coffee House in Malaybalay City">
    <meta property="og:type" content="website">

    <title>Find Us - St Rocks Coffee House</title>
    <link rel="icon" href="../image/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="<?php echo isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?>/public/find-us.php">

    <link rel="stylesheet" href="resources/about.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="resources/fontawesome-free-5.15.4-web/css/all.css?v=<?php echo time(); ?>">
    <style>
        .location-content {
            display: flex;
            gap: 2rem;
            align-items: start;
            margin-bottom: 3rem;
        }

        .location-info {
            flex: 1;
            min-width: 300px;
        }

        .location-info h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .info-item {
            margin-bottom: 1.5rem;
            display: flex;
            align-items: start;
            gap: 1rem;
        }

        .info-item i {
            font-size: 1.5rem;
            color: #8B5A3C;
            margin-top: 0.25rem;
            min-width: 24px;
        }

        .info-item div {
            flex: 1;
        }

        .info-item h4 {
            margin: 0 0 0.5rem 0;
            color: #333;
        }

        .info-item p {
            margin: 0;
            color: #666;
            line-height: 1.6;
        }

        .map-container {
            flex: 1;
            min-width: 300px;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            height: 400px;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        @media (max-width: 768px) {
            .location-content {
                flex-direction: column;
            }

            .map-container {
                min-width: 100%;
                height: 300px;
            }
        }

        .hours-section {
            background: #f5f5f5;
            padding: 2rem;
            border-radius: 8px;
            margin: 2rem 0;
        }

        .hours-section h3 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .hours-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .hour-item {
            background: white;
            padding: 1rem;
            border-radius: 4px;
            border-left: 4px solid #8B5A3C;
        }

        .hour-item strong {
            color: #333;
        }

        .hour-item p {
            margin: 0.5rem 0 0 0;
            color: #666;
        }

        .cta-box {
            background: linear-gradient(135deg, #8B5A3C 0%, #A0694A 100%);
            color: white;
            padding: 2rem;
            border-radius: 8px;
            text-align: center;
            margin-top: 3rem;
        }

        .cta-box h3 {
            margin: 0 0 1rem 0;
            color: white;
        }

        .cta-box p {
            margin: 0 0 1.5rem 0;
            font-size: 1.1rem;
        }

        .cta-box a {
            display: inline-block;
            background: white;
            color: #8B5A3C;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .cta-box a:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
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
                <li><a href="about.php" class="nav-link">About</a></li>
                <li><a href="find-us.php" class="nav-link active">Find Us</a></li>
                <li><a href="../index.php" class="nav-link nav-login"> <?php echo isset($_SESSION['userName']) ? 'Cashier' : 'Login'; ?></a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <h1>Find Us</h1>
        <p>Visit St Rocks Coffee House in Malaybalay City</p>
    </div>

    <!-- Find Us Section -->
    <section class="about-section">
        <div class="container">
            <div class="location-content">
                <div class="location-info">
                    <h3>St Rocks Coffee House</h3>

                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Location</h4>
                            <p>Barangay 2, Magsaysay Street<br>Bukidnon, Near Malaybalay City Police Station<br>Philippines</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Contact</h4>
                            <p>Phone: 0905 078 2463<br>
                                Email: strockscoffeehouse@gmail.com</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <h4>About Us</h4>
                            <p>A cozy and welcoming coffee house known for its rich, bold coffee, friendly service, and relaxing atmosphere. Your perfect escape in Malaybalay.</p>
                        </div>
                    </div>
                </div>

                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d614.9166570810896!2d125.12647194287102!3d8.158314232555519!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32ffa98a5609ba57%3A0x891b4ffcf2ffe66a!2sSt%20Rocks%20Coffee%20House!5e0!3m2!1sen!2sph!4v1775900771523!5m2!1sen!2sph" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            <!-- Opening Hours -->
            <div class="hours-section">
                <h3><i class="fas fa-clock"></i> Opening Hours</h3>
                <div class="hours-grid">
                    <div class="hour-item">
                        <strong>Monday - THURSDAY</strong>
                        <p>10:00 AM - 9:00 PM</p>
                    </div>
                    <div class="hour-item">
                        <strong>Friday & Sunday</strong>
                        <p>10:00 AM - 8:00 PM</p>
                    </div>
                    <div class="hour-item">
                        <strong>Saturday</strong>
                        <p>2:00 PM - 8:30 PM</p>
                    </div>
                </div>
            </div>

            <!-- Additional CTA -->
            <div class="cta-box">
                <h3>Ready to Visit?</h3>
                <p>Experience the warmth and quality coffee that makes St Rocks Coffee House a hidden gem in Malaybalay City.</p>
                <a href="products.php">View Our Menu</a>
            </div>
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
                <p>Near Malaybalay City Police Station, Bukidnon</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 St Rocks Coffee House. All rights reserved.</p>
        </div>
    </footer>

    <script src="resources/about.js?v=<?php echo time(); ?>"></script>
</body>

</html>