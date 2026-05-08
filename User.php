<?php
/**
 * User.php
 * OOP class for user / authentication database operations.
 * Passwords are stored using password_hash(BCRYPT).
 */

class User {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * login($username)
     * Fetches the user row matching the given username.
     * Password verification is done in login.php with password_verify().
     */
    public function login(string $username) {

        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE username = ? LIMIT 1"
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result();
    }

    /**
     * register($username, $password, $role)
     * Hashes the password with BCRYPT and inserts a new user.
     * Returns true on success, false on failure.
     */
    public function register(
        string $username,
        string $password,
        string $role = 'staff'
    ): bool {

        // ✅ HASH PASSWORD BEFORE SAVING
        $hashed = password_hash($password, PASSWORD_BCRYPT);

        if (!$hashed) {
            return false;
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO users (username, password, role)
             VALUES (?, ?, ?)"
        );

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sss",
            $username,
            $hashed,
            $role
        );

        return $stmt->execute();
    }

    /**
     * findByUsername($username)
     * Returns the user row (assoc array) or null if not found.
     * Used by register.php to check for duplicate usernames.
     */
    public function findByUsername(string $username): ?array {

        $stmt = $this->conn->prepare(
            "SELECT id, username FROM users WHERE username = ? LIMIT 1"
        );

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->num_rows > 0
            ? $result->fetch_assoc()
            : null;
    }

    /**
     * getAll()
     * Returns all users — useful for admin views / ML staff analysis.
     */
    public function getAll() {

        return $this->conn->query(
            "SELECT id, username, role
             FROM users
             ORDER BY id ASC"
        );
    }
}
?>