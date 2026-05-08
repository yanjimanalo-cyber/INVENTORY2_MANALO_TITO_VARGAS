<?php
/**
 * auth_admin.php
 * DO NOT affect UI/design — only session + role check
 */

include_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/**
 * ROLE HELPERS (SAFE)
 * Used by UI to show/hide buttons ONLY
 */
function isAdmin() {
    return ($_SESSION['role'] ?? '') === 'admin';
}

function isCustomer() {
    return ($_SESSION['role'] ?? '') === 'customer';
}
?>