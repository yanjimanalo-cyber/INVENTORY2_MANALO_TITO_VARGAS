<?php
/**
 * auth_guard.php
 * STRICTLY for create/update/delete ONLY
 * NO DESIGN CHANGES
 */

require_once 'auth_admin.php';

if (!isAdmin()) {
    header("Location: index.php");
    exit;
}
?>