<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>INVNtory — Sign In</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php
/**
 * login.php
 *
 * After login, redirects:
 *   admin    → dashboard.php
 *   customer → customer_orders.php
 */

include 'config.php';
require_once 'classes/Database.php';
require_once 'classes/User.php';

// Already logged in?
if (isset($_SESSION['user_id'])) {
    $dest = ($_SESSION['role'] ?? '') === 'customer'
          ? 'customer_orders.php'
          : 'dashboard.php';
    header("Location: $dest");
    exit;
}

$db        = (new Database())->connect();
$userClass = new User($db);
$error     = '';

if (isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password']      ?? '';

    $result = $userClass->login($username);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Support both bcrypt hashes (new) and plain-text (legacy)
        $passwordOk = password_verify($password, $user['password'])
                   || $password === $user['password']; // legacy fallback

        if ($passwordOk) {
            // Store role in session so every page can check it
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'customer') {
                header("Location: customer_orders.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;

        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with that username.";
    }
}
?>

<div class="auth-wrapper">
  <div class="auth-card">

    <div class="auth-logo">INVN<span>tory</span></div>
    <p class="auth-subtitle">Sign in to manage your inventory</p>

    <?php if ($error): ?>
      <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control"
               placeholder="Enter your username"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
               required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control"
               placeholder="Enter your password" required>
      </div>

      <button type="submit" name="login" class="btn btn-accent"
              style="width:100%;justify-content:center;margin-top:8px;">
        Sign In →
      </button>
    </form>

    <p class="auth-link">
      No account yet? <a href="register.php">Create one here</a>
    </p>

  </div>
</div>

</body>
</html>
