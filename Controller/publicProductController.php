<?php

require_once __DIR__ . '/../connection/dbh.php';

class PublicProductController extends Connection {
    
    /**
     * Get paginated products for public display
     * @param int $page Current page number
     * @param int $limit Items per page
     * @return array Array containing products and pagination info
     */
    public function getPaginatedProducts($page = 1, $limit = 12) {
        try {
            $pdo = $this->connect();
            
            // Validate inputs
            $page = max(1, (int)$page);
            $limit = min(100, max(1, (int)$limit));
            $offset = ($page - 1) * $limit;
            
            // Get total count
            $countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM products WHERE availability = 'available'");
            $countStmt->execute();
            $countResult = $countStmt->fetch();
            $total = (int)$countResult['total'];
            $totalPages = ceil($total / $limit);
            
            // Get paginated products
            $stmt = $pdo->prepare("
                SELECT p.productID, p.name, p.price, p.category_id, p.availability, c.category_name
                FROM products p
                LEFT JOIN category c ON p.category_id = c.category_id
                WHERE p.availability = 'available'
                ORDER BY p.productID DESC
                LIMIT :limit OFFSET :offset
            ");
            
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $products = $stmt->fetchAll();
            
            return [
                'success' => true,
                'data' => $products,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                    'total_items' => $total,
                    'items_per_page' => $limit,
                    'has_prev' => $page > 1,
                    'has_next' => $page < $totalPages
                ]
            ];
            
        } catch (PDOException $e) {
            return [
                'success' => false,
                'error' => 'Database error retrieving products'
            ];
        }
    }
    
    /**
     * Get product by ID
     * @param int $productID
     * @return array
     */
    public function getProductById($productID) {
        try {
            $pdo = $this->connect();
            
            $stmt = $pdo->prepare("
                SELECT p.productID, p.name, p.price, p.category_id, p.availability, c.category_name
                FROM products p
                LEFT JOIN category c ON p.category_id = c.category_id
                WHERE p.productID = :id AND p.availability = 'available'
            ");
            
            $stmt->bindValue(':id', (int)$productID, PDO::PARAM_INT);
            $stmt->execute();
            
            $product = $stmt->fetch();
            
            return $product ? ['success' => true, 'data' => $product] : ['success' => false, 'error' => 'Product not found'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Database error'];
        }
    }
    
    /**
     * Get products by category
     * @param int $categoryID
     * @param int $page
     * @param int $limit
     * @return array
     */
    public function getProductsByCategory($categoryID, $page = 1, $limit = 12) {
        try {
            $pdo = $this->connect();
            
            $page = max(1, (int)$page);
            $limit = min(100, max(1, (int)$limit));
            $offset = ($page - 1) * $limit;
            $categoryID = (int)$categoryID;
            
            // Get total count
            $countStmt = $pdo->prepare("
                SELECT COUNT(*) as total FROM products 
                WHERE category_id = :cat_id AND availability = 'available'
            ");
            $countStmt->bindValue(':cat_id', $categoryID, PDO::PARAM_INT);
            $countStmt->execute();
            $countResult = $countStmt->fetch();
            $total = (int)$countResult['total'];
            $totalPages = ceil($total / $limit);
            
            // Get paginated products
            $stmt = $pdo->prepare("
                SELECT p.productID, p.name, p.price, p.category_id, p.availability, c.category_name
                FROM products p
                LEFT JOIN category c ON p.category_id = c.category_id
                WHERE p.category_id = :cat_id AND p.availability = 'available'
                ORDER BY p.productID DESC
                LIMIT :limit OFFSET :offset
            ");
            
            $stmt->bindValue(':cat_id', $categoryID, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $products = $stmt->fetchAll();
            
            return [
                'success' => true,
                'data' => $products,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                    'total_items' => $total,
                    'items_per_page' => $limit,
                    'has_prev' => $page > 1,
                    'has_next' => $page < $totalPages
                ]
            ];
            
        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Database error'];
        }
    }
    
    /**
     * Get all categories
     * @return array
     */
    public function getAllCategories() {
        try {
            $pdo = $this->connect();
            
            $stmt = $pdo->prepare("SELECT category_id, category_name FROM category ORDER BY category_name ASC");
            $stmt->execute();
            
            $categories = $stmt->fetchAll();
            
            return ['success' => true, 'data' => $categories];
            
        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Database error'];
        }
    }
}
