<?php
/*
 * navbar.php
 * Role-aware navbar:
 *   admin    → full nav with all links including Developers
 *   customer → no nav links, just brand + user info + logout
 */

$current  = basename($_SERVER['PHP_SELF']);
$role     = $_SESSION['role']     ?? 'customer';
$username = $_SESSION['username'] ?? '';
$initials = strtoupper(substr($username, 0, 1));

function navActive($pages, $current) {
    $pages = is_array($pages) ? $pages : [$pages];
    return in_array($current, $pages) ? 'active' : '';
}
?>

<nav class="navbar">

  <!-- Brand -->
  <a href="<?= $role === 'customer' ? 'customer_orders.php' : 'dashboard.php' ?>"
     class="navbar-brand">
    INVN<span>tory</span>
  </a>

  <!-- ADMIN-ONLY NAV LINKS -->
  <?php if ($role === 'admin'): ?>
  <div class="navbar-links">

    <a href="dashboard.php"
       class="nav-link <?= navActive('dashboard.php', $current) ?>">
      <span class="nav-icon">⊞</span> Dashboard
    </a>

    <a href="index.php"
       class="nav-link <?= navActive(['index.php','create.php','update.php','delete.php','product.php'], $current) ?>">
      <span class="nav-icon">📦</span> Products
    </a>

    <a href="customers.php"
       class="nav-link <?= navActive('customers.php', $current) ?>">
      <span class="nav-icon">👥</span> Customers
    </a>

    <a href="orders.php"
       class="nav-link <?= navActive('orders.php', $current) ?>">
      <span class="nav-icon">🛒</span> Orders
    </a>

    <a href="reports.php"
       class="nav-link <?= navActive('reports.php', $current) ?>">
      <span class="nav-icon">📊</span> Reports
    </a>

    <a href="ml_dashboard.php"
       class="nav-link <?= navActive('ml_dashboard.php', $current) ?>"
       style="position:relative;">
      <span class="nav-icon">🤖</span> ML Insights
      <span style="
        position:absolute;top:4px;right:4px;
        width:7px;height:7px;border-radius:50%;
        background:var(--accent);border:2px solid white;
      "></span>
    </a>

    <a href="about.php"
       class="nav-link <?= navActive('about.php', $current) ?>">
      <span class="nav-icon">ℹ️</span> About
    </a>

    <a href="developers.php"
       class="nav-link <?= navActive('developers.php', $current) ?>">
      <span class="nav-icon">👨‍💻</span> Developers
    </a>

  </div>
  <?php endif; ?>

  <!-- RIGHT: user info + logout -->
  <div class="navbar-end" style="margin-left:auto;">

    <?php if ($role === 'customer'): ?>
    <span style="
      font-size:0.7rem;font-weight:700;letter-spacing:0.8px;
      text-transform:uppercase;
      background:var(--accent-light);color:var(--accent-dark);
      padding:3px 10px;border-radius:99px;
    ">🛒 Customer</span>
    <?php endif; ?>

    <div class="nav-user">
      <div class="nav-avatar"><?= htmlspecialchars($initials) ?></div>
      <span style="font-size:0.85rem;color:var(--nude-600);">
        <?= htmlspecialchars($username) ?>
      </span>
    </div>

    <a href="logout.php" class="btn btn-outline btn-sm"
       style="color:var(--nude-600);">↩ Logout</a>

  </div>

</nav>
