<?php
/**
 * Product.php
 * OOP class for product-related database operations.
 */

class Product {

    private mysqli $conn;

    public function __construct(mysqli $db) {
        $this->conn = $db;
    }

    /** Returns all products ordered by newest first. */
    public function getAll() {
        return $this->conn->query(
            "SELECT * FROM products ORDER BY created_at DESC"
        );
    }

    /** Returns a single product by ID. */
    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }

    /** Returns products with quantity below threshold. */
    public function getLowStock(int $threshold = 5) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM products WHERE quantity < ? ORDER BY quantity ASC"
        );
        $stmt->bind_param("i", $threshold);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>