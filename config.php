<?php
/**
 * config.php
 * Central configuration — session, DB connection, autoloader.
 */

// ── SESSION ───────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── DATABASE (XAMPP LOCAL) ────────────────────────────
$host = "localhost";
$user = "root";
$pass = "";
$name = "db_inventory";

$conn = new mysqli($host, $user, $pass, $name);

if ($conn->connect_error) {
    die(
        "<div style='font-family:Arial;padding:30px;text-align:center;'>"
        . "<h2 style='color:#c0392b;'>Database Connection Failed</h2>"
        . "<p>Check your XAMPP MySQL or database name (<code>db_inventory</code>).</p>"
        . "<hr><small>" . htmlspecialchars($conn->connect_error) . "</small>"
        . "</div>"
    );
}

$conn->set_charset("utf8mb4");

// ── COMPOSER AUTOLOADER (loads Composer packages + /classes) ──
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    // Fallback: manually require OOP classes if Composer isn't installed
    foreach (glob(__DIR__ . '/classes/*.php') as $classFile) {
        require_once $classFile;
    }
}
?>