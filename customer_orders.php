<?php
/**
 * customer_orders.php
 *
 * CUSTOMER PORTAL
 * Customers can SEE everything but can only PLACE ORDERS.
 * No editing, deleting, or any admin CRUD.
 */

include 'config.php';
require_once 'classes/Database.php';
require_once 'classes/User.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit;
}
if (($_SESSION['role'] ?? '') !== 'customer') {
    header("Location: dashboard.php"); exit;
}

$db        = (new Database())->connect();
$userClass = new User($db);
$customerId = $userClass->getCustomerId($_SESSION['user_id']);

if (!$customerId) {
    die("<div style='font-family:sans-serif;padding:60px;text-align:center;'>
      <h2>⚠️ Account setup incomplete</h2>
      <p>Your customer profile was not found. Please contact an admin.</p>
      <a href='logout.php'>← Back to Login</a>
    </div>");
}

// ── Handle order submission ───────────────────────────────────────
$success = $error = '';

if (isset($_POST['order'])) {
    $product_id = intval($_POST['product_id']);
    $qty        = intval($_POST['quantity']);
    $user_id    = intval($_SESSION['user_id']);

    $stockRow = $db->query(
        "SELECT quantity, name FROM products WHERE id = $product_id"
    )->fetch_assoc();

    if (!$stockRow) {
        $error = "Product not found.";
    } elseif ($qty < 1) {
        $error = "Quantity must be at least 1.";
    } elseif ($qty > $stockRow['quantity']) {
        $error = "Not enough stock. Only {$stockRow['quantity']} unit(s) available.";
    } else {
        $stmt = $db->prepare(
            "INSERT INTO orders (customer_id, product_id, user_id, quantity) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("iiii", $customerId, $product_id, $user_id, $qty);
        if ($stmt->execute()) {
            $db->query("UPDATE products SET quantity = quantity - $qty WHERE id = $product_id");
            $success = "Order placed successfully! We'll process it soon.";
        } else {
            $error = "Failed to place order. Please try again.";
        }
    }
}

// ── Fetch all data (read-only) ────────────────────────────────────
$products  = $db->query("SELECT * FROM products ORDER BY name ASC");
$customers = $db->query("SELECT * FROM customers ORDER BY id DESC");
$myOrders  = $db->query(
    "SELECT o.id, p.name AS product, o.quantity, o.created_at
     FROM orders o JOIN products p ON o.product_id = p.id
     WHERE o.customer_id = $customerId ORDER BY o.created_at DESC"
);
$allOrders = $db->query(
    "SELECT o.id, c.name AS customer, p.name AS product, u.username AS placed_by,
            o.quantity, o.created_at
     FROM orders o
     JOIN customers c ON o.customer_id = c.id
     JOIN products  p ON o.product_id  = p.id
     JOIN users     u ON o.user_id     = u.id
     ORDER BY o.created_at DESC LIMIT 20"
);

// Stats
function countTable($db, $table) {
    $r = $db->query("SELECT COUNT(*) AS c FROM $table");
    return $r ? $r->fetch_assoc()['c'] : 0;
}
$totalProducts  = countTable($db, 'products');
$totalCustomers = countTable($db, 'customers');
$totalOrders    = countTable($db, 'orders');
$myOrderCount   = $myOrders ? $myOrders->num_rows : 0;

// Active tab from URL
$tab = $_GET['tab'] ?? 'dashboard';
$validTabs = ['dashboard', 'products', 'orders', 'my-orders'];
if (!in_array($tab, $validTabs)) $tab = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>INVNtory — Customer Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛒</text></svg>">
</head>
<body>

<!-- ── Customer Navbar ── -->
<nav class="navbar">
  <a href="customer_orders.php" class="navbar-brand">
    INVN<span>tory</span>
    <span style="font-size:0.65rem;font-weight:700;letter-spacing:1px;
      background:var(--accent-light);color:var(--accent-dark);
      padding:2px 8px;border-radius:99px;margin-left:8px;vertical-align:middle;">
      CUSTOMER
    </span>
  </a>

  <!-- Nav tabs — view only, no CRUD links -->
  <div class="navbar-links">
    <a href="?tab=dashboard"
       class="nav-link <?= $tab==='dashboard' ? 'active' : '' ?>">
      ⊞ Dashboard
    </a>
    <a href="?tab=products"
       class="nav-link <?= $tab==='products' ? 'active' : '' ?>">
      📦 Products
    </a>
    <a href="?tab=orders"
       class="nav-link <?= $tab==='orders' ? 'active' : '' ?>">
      📊 All Orders
    </a>
    <a href="?tab=my-orders"
       class="nav-link <?= $tab==='my-orders' ? 'active' : '' ?>"
       style="position:relative;">
      🛒 My Orders
      <?php if ($myOrderCount > 0): ?>
      <span style="
        position:absolute;top:2px;right:2px;
        min-width:16px;height:16px;padding:0 4px;
        background:var(--accent);color:#fff;
        font-size:0.6rem;font-weight:700;
        border-radius:99px;border:2px solid white;
        display:flex;align-items:center;justify-content:center;
      "><?= $myOrderCount ?></span>
      <?php endif; ?>
    </a>
  </div>

  <div class="navbar-end" style="margin-left:auto;">
    <span style="font-size:0.7rem;font-weight:700;letter-spacing:0.8px;
      text-transform:uppercase;background:var(--accent-light);color:var(--accent-dark);
      padding:3px 10px;border-radius:99px;">🛒 Customer</span>
    <div class="nav-user">
      <div class="nav-avatar">
        <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
      </div>
      <span style="font-size:0.85rem;color:var(--nude-600);">
        <?= htmlspecialchars($_SESSION['username']) ?>
      </span>
    </div>
    <a href="logout.php" class="btn btn-outline btn-sm" style="color:var(--nude-600);">
      ↩ Logout
    </a>
  </div>
</nav>

<div class="page-wrapper">

  <!-- Alerts (shown on all tabs) -->
  <?php if ($success): ?>
    <div class="alert alert-success">✔ <?= $success ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <!-- ══════════════════════════════════════════════════════════
       TAB: DASHBOARD
       ══════════════════════════════════════════════════════════ -->
  <?php if ($tab === 'dashboard'): ?>

  <div class="hero">
    <span class="hero-label">Customer Portal</span>
    <h1>Hello, <em><?= htmlspecialchars($_SESSION['username']) ?></em> 👋</h1>
    <p>Welcome to INVNtory. Browse products, place orders, and track your history.</p>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <span class="stat-icon">📦</span>
      <div class="stat-value"><?= $totalProducts ?></div>
      <div class="stat-label">Products Available</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">👥</span>
      <div class="stat-value"><?= $totalCustomers ?></div>
      <div class="stat-label">Total Customers</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🛒</span>
      <div class="stat-value"><?= $totalOrders ?></div>
      <div class="stat-label">Total Orders</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">📋</span>
      <div class="stat-value"><?= $myOrderCount ?></div>
      <div class="stat-label">My Orders</div>
    </div>
  </div>

  <!-- Quick action cards — only "Place Order" is interactive -->
  <div class="action-grid">
    <a href="?tab=products" class="action-card">
      <div class="action-card-icon">📦</div>
      <div class="action-card-title">Browse Products</div>
      <div class="action-card-desc">View all available items in the inventory.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="?tab=my-orders" class="action-card" style="border:2px solid var(--accent-mid);">
      <div class="action-card-icon">🛒</div>
      <div class="action-card-title">Place an Order</div>
      <div class="action-card-desc">Choose a product and submit your order.</div>
      <span class="action-card-arrow">↗</span>
    </a>
    <a href="?tab=orders" class="action-card">
      <div class="action-card-icon">📊</div>
      <div class="action-card-title">View All Orders</div>
      <div class="action-card-desc">See the full order history across all customers.</div>
      <span class="action-card-arrow">↗</span>
    </a>
  </div>

  <!-- ══════════════════════════════════════════════════════════
       TAB: PRODUCTS (view-only, no add/edit/delete buttons)
       ══════════════════════════════════════════════════════════ -->
  <?php elseif ($tab === 'products'): ?>

  <div class="page-header">
    <div>
      <h2>Product <em>Inventory</em></h2>
      <p>All available stock items. To order, go to My Orders tab.</p>
    </div>
    <a href="?tab=my-orders" class="btn btn-accent">🛒 Place an Order</a>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>All Products</h3>
      <span class="badge badge-warm"><?= $products->num_rows ?> items</span>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Stock</th>
            <th>Added</th>
            <!-- NO Actions column — customers cannot edit/delete -->
          </tr>
        </thead>
        <tbody>
          <?php if ($products->num_rows === 0): ?>
          <tr><td colspan="5">
            <div class="empty-state">
              <span class="empty-state-icon">📦</span>
              <h3>No products yet</h3>
            </div>
          </td></tr>
          <?php else: while ($row = $products->fetch_assoc()): ?>
          <tr>
            <td class="td-id">#<?= $row['id'] ?></td>
            <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
            <td style="max-width:280px;color:var(--nude-600);font-size:0.85rem;">
              <?= htmlspecialchars($row['description']) ?>
            </td>
            <td>
              <span class="qty-pill <?= $row['quantity'] < 5 ? 'low' : 'ok' ?>">
                <?= $row['quantity'] < 5 ? '⚠' : '✔' ?> <?= $row['quantity'] ?>
              </span>
            </td>
            <td style="color:var(--nude-500);font-size:0.82rem;">
              <?= date('M d, Y', strtotime($row['created_at'])) ?>
            </td>
          </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ══════════════════════════════════════════════════════════
       TAB: ALL ORDERS (view-only report)
       ══════════════════════════════════════════════════════════ -->
  <?php elseif ($tab === 'orders'): ?>

  <div class="page-header">
    <div>
      <h2>Order <em>Reports</em></h2>
      <p>Full transaction log across all customers. View only.</p>
    </div>
    <a href="?tab=my-orders" class="btn btn-accent">🛒 Place an Order</a>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>All Transactions</h3>
      <span class="badge badge-warm">
        <?= $allOrders ? $allOrders->num_rows : 0 ?> recent orders
      </span>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Placed By</th>
            <th>Qty</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$allOrders || $allOrders->num_rows === 0): ?>
          <tr><td colspan="6">
            <div class="empty-state">
              <span class="empty-state-icon">📊</span>
              <h3>No orders yet</h3>
            </div>
          </td></tr>
          <?php else: while ($o = $allOrders->fetch_assoc()): ?>
          <tr>
            <td class="td-id">#<?= $o['id'] ?></td>
            <td>
              <!-- Highlight if it's this customer's own order -->
              <?php if ($o['customer'] === $_SESSION['username']): ?>
                <strong style="color:var(--accent);">
                  <?= htmlspecialchars($o['customer']) ?> <em style="font-size:0.72rem;">(you)</em>
                </strong>
              <?php else: ?>
                <?= htmlspecialchars($o['customer']) ?>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($o['product']) ?></td>
            <td style="color:var(--nude-500);font-size:0.82rem;">
              <?= htmlspecialchars($o['placed_by']) ?>
            </td>
            <td><span class="qty-pill ok">✔ <?= $o['quantity'] ?></span></td>
            <td style="color:var(--nude-500);font-size:0.82rem;">
              <?= date('M d, Y — g:i A', strtotime($o['created_at'])) ?>
            </td>
          </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ══════════════════════════════════════════════════════════
       TAB: MY ORDERS + PLACE ORDER FORM
       ══════════════════════════════════════════════════════════ -->
  <?php elseif ($tab === 'my-orders'): ?>

  <div class="page-header">
    <div>
      <h2>My <em>Orders</em></h2>
      <p>Place a new order or review your order history.</p>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:380px 1fr;gap:24px;align-items:start;">

    <!-- Place Order Form -->
    <div class="card">
      <div class="card-header"><h3>🛒 Place an Order</h3></div>
      <div class="card-body">
        <form method="POST" action="?tab=my-orders">
          <div class="form-group">
            <label class="form-label">Choose a Product</label>
            <select name="product_id" class="form-control" required>
              <option value="">— Select a product —</option>
              <?php
                $products->data_seek(0);
                while ($p = $products->fetch_assoc()):
              ?>
              <option value="<?= $p['id'] ?>"
                      <?= $p['quantity'] < 1 ? 'disabled' : '' ?>>
                <?= htmlspecialchars($p['name']) ?>
                (<?= $p['quantity'] ?> in stock)
                <?= $p['quantity'] < 1 ? '— Out of stock' : '' ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control"
                   min="1" placeholder="How many?" required>
          </div>
          <button type="submit" name="order" class="btn btn-accent"
                  style="width:100%;justify-content:center;">
            Place Order →
          </button>
        </form>
      </div>
    </div>

    <!-- My Order History -->
    <div class="card">
      <div class="card-header">
        <h3>📋 My Order History</h3>
        <span class="badge badge-warm"><?= $myOrderCount ?> orders</span>
      </div>

      <?php if ($myOrderCount === 0): ?>
        <div class="card-body">
          <div class="empty-state">
            <span class="empty-state-icon">🛒</span>
            <h3>No orders yet</h3>
            <p>Place your first order using the form on the left.</p>
          </div>
        </div>
      <?php else: ?>
        <div style="overflow-x:auto;">
          <table class="data-table">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $myOrders->data_seek(0); while ($o = $myOrders->fetch_assoc()): ?>
              <tr>
                <td class="td-id">#<?= $o['id'] ?></td>
                <td><strong><?= htmlspecialchars($o['product']) ?></strong></td>
                <td><span class="qty-pill ok">✔ <?= $o['quantity'] ?></span></td>
                <td style="font-size:0.82rem;color:var(--nude-500);">
                  <?= date('M d, Y — g:i A', strtotime($o['created_at'])) ?>
                </td>
                <td>
                  <span style="display:inline-flex;align-items:center;gap:4px;
                    padding:3px 10px;border-radius:99px;
                    background:var(--success-light);color:#006d55;
                    font-size:0.75rem;font-weight:600;">
                    ✔ Received
                  </span>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

  </div><!-- end grid -->

  <?php endif; // end tab switch ?>

</div><!-- end page-wrapper -->

<footer class="site-footer">
  <p>&copy; <?= date('Y') ?> <strong>INVNtory</strong> — Customer Portal</p>
  <p style="font-size:0.78rem;color:var(--nude-400);">
    Need help? Contact your administrator.
  </p>
</footer>

</body>
</html>