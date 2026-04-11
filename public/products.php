<?php
// Products Listing Page
require_once '../function.php';
require_once '../Controller/publicProductController.php';

$controller = new PublicProductController();

// Get current page from query parameter
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);

// Get category filter if provided
$categoryFilter = isset($_GET['category']) ? (int)$_GET['category'] : null;

// Get products
if ($categoryFilter) {
    $result = $controller->getProductsByCategory($categoryFilter, $page, 12);
} else {
    $result = $controller->getPaginatedProducts($page, 12);
}

$products = $result['success'] ? $result['data'] : [];
$pagination = $result['success'] ? $result['pagination'] : [];

// Get all categories for filter
$categoriesResult = $controller->getAllCategories();
$categories = $categoriesResult['success'] ? $categoriesResult['data'] : [];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse our complete menu at St Rocks Coffee House. Quality coffee, drinks, and treats in Malaybalay City.">
    <meta name="keywords" content="menu, coffee, drinks, cafe, Malaybalay">
    <meta name="author" content="St Rocks Coffee House">

    <!-- Open Graph -->
    <meta property="og:title" content="St Rocks Coffee House - Menu">
    <meta property="og:description" content="Browse our café menu featuring quality coffee and specialty drinks">
    <meta property="og:type" content="website">

    <title>Menu - St Rocks Coffee House</title>
    <link rel="icon" href="../image/favicon.ico" type="image/x-icon">
    <link rel="canonical" href="<?php echo isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?>/public/products.php">

    <link rel="stylesheet" href="resources/products.css?v=<?php echo time(); ?>">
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
                <li><a href="products.php" class="nav-link active">Menu</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
                <li><a href="find-us.php" class="nav-link">Find Us</a></li>
                <li><a href="../index.php" class="nav-link nav-login"> <?php echo isset($_SESSION['userName']) ? 'Cashier' : 'Login'; ?></a></li>
            </ul>
        </div>
    </nav>

    <!-- Products Section -->
    <div class="products-wrapper">
        <div class="page-hero">
            <h1>St Rocks Coffee House Menu</h1>
            <p>Explore our café selection of quality coffee, drinks, and refreshments</p>
        </div>

        <div class="container products-container">
            <aside class="sidebar">
                <div class="filter-group">
                    <h3>Filter by Category</h3>
                    <div class="category-filter">
                        <a href="products.php" class="filter-item <?php echo !$categoryFilter ? 'active' : ''; ?>">
                            <i class="fas fa-th"></i> All Products
                        </a>
                        <?php foreach ($categories as $cat): ?>
                            <a href="products.php?category=<?php echo urlencode($cat['category_id']); ?>"
                                class="filter-item <?php echo ($categoryFilter == $cat['category_id']) ? 'active' : ''; ?>">
                                <i class="fas fa-circle"></i> <?php echo htmlspecialchars($cat['category_name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>

            <main class="main-content">
                <div class="page-header">
                    <h2><?php echo $categoryFilter ? 'Category: ' . htmlspecialchars(array_search($categoryFilter, array_column($categories, 'category_id')) !== false ? $categories[array_search($categoryFilter, array_column($categories, 'category_id'))]['category_name'] : 'Products') : 'All Menu Items'; ?></h2>
                    <p class="subtitle">Explore our premium selection</p>
                </div>

                <?php if (!empty($products)): ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <div class="product-image-wrapper">
                                    <?php
                                    $productName = strtolower(str_replace(' ', '', $product['name']));
                                    $imagePath = "../image/stockImg/{$productName}.png";
                                    $fallbackImage = "../image/stockImg/cappuccino.png";
                                    ?>
                                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image" onerror="this.src='<?php echo $fallbackImage; ?>'">
                                    <?php if ($product['availability'] != "Not-available"): ?>
                                        <span class="badge">Available</span>
                                    <?php else: ?>
                                        <span class="badge badgered">Not Available</span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-details">
                                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <p class="category"><?php echo htmlspecialchars($product['category_name'] ?? 'Menu Item'); ?></p>
                                    <p class="price">₱<?php echo number_format($product['price'], 2); ?></p>
                                    <small class="product-id">Product ID: <?php echo $product['productID']; ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($pagination['total_pages'] > 1): ?>
                        <div class="pagination">
                            <?php if ($pagination['has_prev']): ?>
                                <a href="products.php?page=<?php echo $pagination['current_page'] - 1; ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?>" class="btn-page">&laquo; Previous</a>
                            <?php else: ?>
                                <span class="btn-page disabled" style="opacity: 60%;">&laquo; Previous</span>
                            <?php endif; ?>

                            <div class="page-numbers">
                                <?php
                                $start = max(1, $pagination['current_page'] - 2);
                                $end = min($pagination['total_pages'], $pagination['current_page'] + 2);

                                for ($i = $start; $i <= $end; $i++):
                                ?>
                                    <a href="products.php?page=<?php echo $i; ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?>"
                                        class="page-num <?php echo ($i == $pagination['current_page']) ? 'active' : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>
                            </div>

                            <?php if ($pagination['has_next']): ?>
                                <a href="products.php?page=<?php echo $pagination['current_page'] + 1; ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?>" class="btn-page">Next &raquo;</a>
                            <?php else: ?>
                                <span class="btn-page disabled" style="opacity: 60%;">Next &raquo;</span>
                            <?php endif; ?>
                        </div>

                        <div class="pagination-info" style="text-align: center;">
                            <p>Showing <?php echo (($pagination['current_page'] - 1) * $pagination['items_per_page'] + 1); ?> to <?php echo min($pagination['current_page'] * $pagination['items_per_page'], $pagination['total_items']); ?> of <?php echo $pagination['total_items']; ?> products</p>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h2>No Products Found</h2>
                        <p>Sorry, no products are currently available in this category.</p>
                        <a href="products.php" class="btn btn-primary">View All Products</a>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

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

    <script src="resources/products.js?v=<?php echo time(); ?>"></script>
</body>

</html>