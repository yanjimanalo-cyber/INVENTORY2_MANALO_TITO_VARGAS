<?php
/**
 * MLModel.php
 * Handles all Machine Learning logic for INVNtory.
 * Uses statistical methods (mean-threshold classification, ranking)
 * to classify/predict customer behavior from MySQL order data.
 */

class MLModel {

    private mysqli $conn;

    public function __construct(mysqli $db) {
        $this->conn = $db;
    }

    // ── 1. PREPROCESS ─────────────────────────────────
    public function preprocessData(): array {
        $sql = "
            SELECT
                o.customer_id,
                c.name       AS customer_name,
                p.name       AS product_name,
                o.quantity,
                o.created_at
            FROM orders o
            JOIN customers c ON o.customer_id = c.id
            JOIN products  p ON o.product_id  = p.id
            ORDER BY o.customer_id
        ";

        $result    = $this->conn->query($sql);
        $customers = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $cid = $row['customer_id'];
                if (!isset($customers[$cid])) {
                    $customers[$cid] = [
                        'name'        => $row['customer_name'],
                        'order_count' => 0,
                        'total_qty'   => 0,
                        'products'    => [],
                    ];
                }
                $customers[$cid]['order_count']++;
                $customers[$cid]['total_qty'] += $row['quantity'];
                $customers[$cid]['products'][] = $row['product_name'];
            }
        }

        return $customers;
    }

    // ── 2. TRAIN ──────────────────────────────────────
    public function trainModel(array $customers): array {
        if (empty($customers)) {
            return ['mean_orders' => 0, 'high_threshold' => 0, 'low_threshold' => 0];
        }

        $orderCounts = array_column($customers, 'order_count');
        $mean        = array_sum($orderCounts) / count($orderCounts);

        return [
            'mean_orders'    => round($mean, 2),
            'high_threshold' => $mean + 0.5,
            'low_threshold'  => max(1, $mean - 0.5),
        ];
    }

    // ── 3. PREDICT ────────────────────────────────────
    public function predict(array $customers, array $thresholds): array {
        foreach ($customers as &$customer) {
            $orders = $customer['order_count'];
            if ($orders >= $thresholds['high_threshold']) {
                $customer['segment']    = 'Frequent Buyer';
                $customer['prediction'] = 'Very likely to order again';
                $customer['badge']      = 'badge-high';
                $customer['icon']       = '🔥';
            } elseif ($orders >= $thresholds['low_threshold']) {
                $customer['segment']    = 'Occasional Buyer';
                $customer['prediction'] = 'Moderately likely to order again';
                $customer['badge']      = 'badge-mid';
                $customer['icon']       = '🛒';
            } else {
                $customer['segment']    = 'New / Rare Buyer';
                $customer['prediction'] = 'Needs engagement to order again';
                $customer['badge']      = 'badge-low';
                $customer['icon']       = '🌱';
            }
        }
        unset($customer);
        return $customers;
    }

    // ── 4. TOP CUSTOMERS ─────────────────────────────
    public function getTopCustomers(array $customers, int $limit = 3): array {
        usort($customers, fn($a, $b) => $b['total_qty'] - $a['total_qty']);
        return array_slice($customers, 0, $limit);
    }

    // ── 5. PRODUCT RECOMMENDATIONS ───────────────────
    public function getProductRecommendations(int $limit = 5): array {
        $sql = "
            SELECT p.name, SUM(o.quantity) AS total_ordered, COUNT(o.id) AS order_count
            FROM orders o
            JOIN products p ON o.product_id = p.id
            GROUP BY o.product_id
            ORDER BY total_ordered DESC
            LIMIT ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $out = [];
        while ($row = $result->fetch_assoc()) {
            $out[] = $row;
        }
        return $out;
    }

    // ── 6. STAFF PERFORMANCE ─────────────────────────
    public function getStaffPerformance(): array {
        $sql = "
            SELECT u.username, COUNT(o.id) AS orders_handled, SUM(o.quantity) AS total_qty_processed
            FROM orders o
            JOIN users u ON o.user_id = u.id
            GROUP BY o.user_id
            ORDER BY orders_handled DESC
        ";
        $result = $this->conn->query($sql);
        $staff  = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $staff[] = $row;
            }
        }
        return $staff;
    }

    // ── 7. SENTIMENT ANALYSIS ────────────────────────
    public function analyzeSentiment(string $text): ?array {
        if (!class_exists('Sentiment\Analyzer')) {
            return null;
        }
        $analyzer = new \Sentiment\Analyzer();
        return $analyzer->getSentiment($text);
    }

    public function getAllProductText(): string {
        $sql    = "SELECT name, description FROM products";
        $result = $this->conn->query($sql);
        $text   = '';
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $text .= ' ' . $row['name'] . ' ' . $row['description'];
            }
        }
        return trim($text);
    }
}
?>