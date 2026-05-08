<?php
require_once 'auth_admin.php'; // handles session check + blocks customers

function getCount($conn, $table) {
    $result = $conn->query("SELECT COUNT(*) AS c FROM $table");
    if ($result) { $row = $result->fetch_assoc(); return $row['c'] ?? 0; }
    return 0;
}

$prod_count  = getCount($conn, 'products');
$cust_count  = getCount($conn, 'customers');
$order_count = getCount($conn, 'orders');
$user_count  = getCount($conn, 'users');

$page_title = "Dashboard";
include 'head.php';
?>
<?php include 'navbar.php'; ?>

<div class="page-wrapper">
  <div class="hero">
    <span class="hero-label">Welcome back</span>
    <h1>Hello, <em><?= htmlspecialchars($_SESSION['username']) ?></em> 👋</h1>
    <p>Your inventory is live. Here's a quick overview of what's happening today.</p>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <span class="stat-icon">📦</span>
      <div class="stat-value"><?= $prod_count ?></div>
      <div class="stat-label">Total Products</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">👥</span>
      <div class="stat-value"><?= $cust_count ?></div>
      <div class="stat-label">Customers</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🛒</span>
      <div class="stat-value"><?= $order_count ?></div>
      <div class="stat-label">Orders Placed</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🧑‍💼</span>
      <div class="stat-value"><?= $user_count ?></div>
      <div class="stat-label">Staff Accounts</div>
    </div>
  </div>

  <div class="action-grid">
    <a href="index.php" class="action-card">
      <div class="action-card-icon">📦</div>
      <div class="action-card-title">Products</div>
      <div class="action-card-desc">View, add, edit and remove inventory items.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="customers.php" class="action-card">
      <div class="action-card-icon">👥</div>
      <div class="action-card-title">Customers</div>
      <div class="action-card-desc">Manage your customer directory and contact info.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="orders.php" class="action-card">
      <div class="action-card-icon">🛒</div>
      <div class="action-card-title">Orders</div>
      <div class="action-card-desc">Place new orders linking customers to products.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="reports.php" class="action-card">
      <div class="action-card-icon">📊</div>
      <div class="action-card-title">Reports</div>
      <div class="action-card-desc">Full transaction history with customer and staff details.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="ml_dashboard.php" class="action-card" style="border:2px solid var(--accent-mid);">
      <div class="action-card-icon">🤖</div>
      <div class="action-card-title">ML Dashboard <span style="font-size:0.7rem;color:var(--accent);font-weight:700;">NEW</span></div>
      <div class="action-card-desc">AI insights — customer segments, predictions, recommendations.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="about.php" class="action-card">
      <div class="action-card-icon">ℹ️</div>
      <div class="action-card-title">About</div>
      <div class="action-card-desc">Learn about this system and its technologies.</div>
      <span class="action-card-arrow">↗</span>
    </a>
  </div>
</div>

<?php include 'footer.php'; ?>
