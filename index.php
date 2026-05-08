<?php
require_once 'auth_admin.php';
require_once 'classes/Database.php';
require_once 'classes/Product.php';

$db      = (new Database())->connect();
$product = new Product($db);
$result  = $product->getAll();

$page_title = "Products";
include 'head.php';
?>
<?php include 'navbar.php'; ?>

<div class="page-wrapper">
  <div class="page-header">
    <div>
      <h2>Product <em>Inventory</em></h2>
      <p>All stock items — add, edit or remove as needed.</p>
    </div>
    <div class="btn-group">
      <a href="create.php" class="btn btn-accent">＋ Add Product</a>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>All Products</h3>
      <span class="badge badge-warm"><?= $result->num_rows ?> items</span>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr><th>ID</th><th>Name</th><th>Description</th><th>Quantity</th><th>Added</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows === 0): ?>
          <tr><td colspan="6">
            <div class="empty-state">
              <span class="empty-state-icon">📦</span>
              <h3>No products yet</h3>
              <p>Add your first product to get started.</p>
            </div>
          </td></tr>
          <?php else: ?>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td class="td-id">#<?= $row['id'] ?></td>
            <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
            <td style="max-width:260px;color:var(--nude-600);"><?= htmlspecialchars($row['description']) ?></td>
            <td>
              <span class="qty-pill <?= $row['quantity'] < 5 ? 'low' : 'ok' ?>">
                <?= $row['quantity'] < 5 ? '⚠' : '✔' ?> <?= $row['quantity'] ?>
              </span>
            </td>
            <td style="color:var(--nude-500);font-size:0.82rem;"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
            <td>
              <div class="btn-group">
                <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-ghost btn-sm">✏ Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger-ghost btn-sm"
                   onclick="return confirm('Delete \'<?= htmlspecialchars($row['name']) ?>\'?')">✕ Delete</a>
              </div>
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
