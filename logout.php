<?php
/**
 * logout.php
 * Destroys the session and redirects to login.
 */
include 'config.php'; // handles session_start() safely

$_SESSION = [];
session_destroy();

header("Location: login.php");
exit;
?>