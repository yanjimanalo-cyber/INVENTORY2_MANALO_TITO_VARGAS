<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>INVNtory — Create Account</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php
/**
 * register.php
 *
 * Roles:
 *   admin    — full system access
 *   customer — can only place & view their own orders
 *              automatically inserted into the customers table on signup
 */

include 'config.php';
require_once 'classes/Database.php';
require_once 'classes/User.php';

// Already logged in? Redirect by role.
if (isset($_SESSION['user_id'])) {
    $dest = ($_SESSION['role'] ?? '') === 'customer'
          ? 'customer_orders.php'
          : 'dashboard.php';
    header("Location: $dest");
    exit;
}

$db        = (new Database())->connect();
$userClass = new User($db);
$success   = $error = '';

if (isset($_POST['register'])) {

    $username = trim($_POST['username']         ?? '');
    $email    = trim($_POST['email']            ?? '');
    $phone    = trim($_POST['phone']            ?? '');
    $password = $_POST['password']              ?? '';
    $confirm  = $_POST['confirm_password']      ?? '';
    $role     = in_array($_POST['role'] ?? '', ['customer', 'admin'])
                    ? $_POST['role'] : 'customer';

    // ── Validation ────────────────────────────────────────
    if (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif ($userClass->findByUsername($username)) {
        $error = "That username is already taken.";
    } else {
        // register() also inserts into customers table if role = 'customer'
        if ($userClass->register($username, $password, $role, $email, $phone)) {
            $success = "Account created as <strong>" . ucfirst($role) . "</strong>! "
                     . "<a href='login.php'>Click here to sign in</a>.";
        } else {
            $error = "Database error. Please try again.";
        }
    }
}

$selectedRole = $_POST['role'] ?? 'customer';
?>

<div class="auth-wrapper">
  <div class="auth-card" style="max-width:480px;">

    <div class="auth-logo">INVN<span>tory</span></div>
    <p class="auth-subtitle">Create your account</p>

    <?php if ($success): ?>
      <div class="alert alert-success">✔ <?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

      <!-- Username -->
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control"
               placeholder="At least 3 characters" required
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>

      <!-- Email (optional, stored in customers table) -->
      <div class="form-group">
        <label class="form-label">
          Email <span style="color:var(--nude-400);font-weight:400;">(optional)</span>
        </label>
        <input type="email" name="email" class="form-control"
               placeholder="your@email.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <!-- Phone (optional) -->
      <div class="form-group">
        <label class="form-label">
          Phone <span style="color:var(--nude-400);font-weight:400;">(optional)</span>
        </label>
        <input type="text" name="phone" class="form-control"
               placeholder="+63 9XX XXX XXXX"
               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
      </div>

      <!-- Password -->
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control"
               placeholder="At least 6 characters" required>
      </div>

      <!-- Confirm Password -->
      <div class="form-group">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control"
               placeholder="Repeat your password" required>
      </div>

      <!-- ── Role Selector ── -->
      <div class="form-group">
        <label class="form-label">Account Type</label>
        <div class="role-selector">

          <!-- Customer (default) -->
          <label class="role-option <?= $selectedRole === 'customer' ? 'selected' : '' ?>">
            <input type="radio" name="role" value="customer"
                   <?= $selectedRole === 'customer' ? 'checked' : '' ?>>
            <div class="role-option-inner">
              <span class="role-icon">🛒</span>
              <div>
                <div class="role-title">Customer</div>
                <div class="role-desc">Browse &amp; place orders only</div>
              </div>
            </div>
          </label>

          <!-- Admin -->
          <label class="role-option <?= $selectedRole === 'admin' ? 'selected' : '' ?>">
            <input type="radio" name="role" value="admin"
                   <?= $selectedRole === 'admin' ? 'checked' : '' ?>>
            <div class="role-option-inner">
              <span class="role-icon">👑</span>
              <div>
                <div class="role-title">Admin</div>
                <div class="role-desc">Full system access</div>
              </div>
            </div>
          </label>

        </div><!-- end role-selector -->

        <!-- Context hint — changes text based on selected role -->
        <p class="form-hint" id="role-hint">
          <?= $selectedRole === 'admin'
            ? '👑 Admin accounts have full access to all system features.'
            : '🛒 Customer accounts can only browse products and place orders.' ?>
        </p>
      </div>
      <!-- ── End Role Selector ── -->

      <button type="submit" name="register" class="btn btn-accent"
              style="width:100%;justify-content:center;margin-top:8px;">
        Create Account →
      </button>
    </form>

    <p class="auth-link">Already have an account? <a href="login.php">Sign in here</a></p>

  </div>
</div>

<script>
  // Highlight selected role card + update hint text
  const hints = {
    customer: '🛒 Customer accounts can only browse products and place orders.',
    admin:    '👑 Admin accounts have full access to all system features.'
  };

  document.querySelectorAll('.role-option input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', () => {
      document.querySelectorAll('.role-option')
              .forEach(el => el.classList.remove('selected'));
      radio.closest('.role-option').classList.add('selected');
      document.getElementById('role-hint').textContent = hints[radio.value] ?? '';
    });
  });
</script>

</body>
</html>
