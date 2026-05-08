<?php
/**
 * Auth.php
 * Centralized authentication & role-based access control.
 * 
 * Usage:
 *   Auth::requireLogin()    — redirect to login if not logged in
 *   Auth::requireAdmin()    — redirect with error if not admin
 *   Auth::isAdmin()         — returns true if current user is admin
 *   Auth::isStaff()         — returns true if current user is staff (not admin)
 *   Auth::user()            — returns current user session data
 */

class Auth {

    /**
     * Require the user to be logged in.
     * Redirects to login.php if no session exists.
     */
    public static function requireLogin(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
    }

    /**
     * Require the user to be an admin.
     * Sets an access_error in session and redirects back if not.
     */
    public static function requireAdmin(): void {
        self::requireLogin();
        if (!self::isAdmin()) {
            $_SESSION['access_error'] = "⛔ You do not have permission to perform that action.";
            header("Location: index.php");
            exit;
        }
    }

    /**
     * Returns true if the logged-in user has the 'admin' role.
     */
    public static function isAdmin(): bool {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    /**
     * Returns true if the logged-in user has the 'staff' role.
     */
    public static function isStaff(): bool {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'staff';
    }

    /**
     * Returns the current user's session data as an array.
     */
    public static function user(): array {
        return [
            'id'       => $_SESSION['user_id']  ?? null,
            'username' => $_SESSION['username'] ?? null,
            'role'     => $_SESSION['role']     ?? null,
        ];
    }
}
?>