<?php
require_once 'auth_admin.php';

$sql = "SELECT o.id, c.name AS customer, p.name AS product, u.username AS staff,
               o.quantity, o.created_at
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        JOIN products  p ON o.product_id  = p.id
        JOIN users     u ON o.user_id     = u.id
        ORDER BY o.created_at DESC";

$result = $conn->query($sql);

$page_title = "Reports";
include 'head.php';
include 'navbar.php';
?>

<div class="page-wrapper">
  <div class="page-header">
    <div>
      <h2>Order <em>Reports</em></h2>
      <p>Full transaction log — customers, products, and staff.</p>
    </div>
    <a href="orders.php" class="btn btn-accent">＋ New Order</a>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>All Transactions</h3>
      <span class="badge badge-warm"><?= $result ? $result->num_rows : 0 ?> orders</span>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr><th>Order ID</th><th>Customer</th><th>Product</th><th>Staff/User</th><th>Qty</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php if (!$result || $result->num_rows === 0): ?>
          <tr><td colspan="6">
            <div class="empty-state">
              <span class="empty-state-icon">📊</span>
              <h3>No orders yet</h3>
              <p>Place an order to see it appear here.</p>
            </div>
          </td></tr>
          <?php else: ?>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td class="td-id">#<?= $row['id'] ?></td>
            <td><strong><?= htmlspecialchars($row['customer']) ?></strong></td>
            <td><?= htmlspecialchars($row['product']) ?></td>
            <td><?= htmlspecialchars($row['staff']) ?></td>
            <td><span class="qty-pill ok">✔ <?= $row['quantity'] ?></span></td>
            <td style="color:var(--nude-500);font-size:0.82rem;">
              <?= date('M d, Y — g:i A', strtotime($row['created_at'])) ?>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
