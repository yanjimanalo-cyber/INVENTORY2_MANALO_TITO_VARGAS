<?php
/**
 * Database.php
 * OOP database connection class.
 * 
 * ── LOCAL XAMPP ──────────────────────────────────────
 * $host     = "localhost"
 * $user     = "root"
 * $password = ""
 * $dbname   = "db_inventory"
 * ─────────────────────────────────────────────────────
 * Switch to your live credentials when deploying.
 */

class Database {

    private string $host     = "localhost";
    private string $user     = "root";
    private string $password = "";
    private string $dbname   = "db_inventory";

    private ?mysqli $conn = null;

    /**
     * connect()
     * Creates and returns a MySQLi connection.
     */
    public function connect(): mysqli {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->dbname
        );

        if ($this->conn->connect_error) {
            die(
                "<div style='font-family:Arial;padding:30px;text-align:center;'>"
                . "<h2 style='color:red;'>Database Connection Failed</h2>"
                . "<p>Check your XAMPP MySQL or database name.</p>"
                . "<hr><small>" . htmlspecialchars($this->conn->connect_error) . "</small>"
                . "</div>"
            );
        }

        $this->conn->set_charset("utf8mb4");
        return $this->conn;
    }
}
?>