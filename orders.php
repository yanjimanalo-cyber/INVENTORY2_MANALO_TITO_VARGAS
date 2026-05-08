<?php
require_once 'auth_admin.php';

if (isCustomer()) {
    $uid = $_SESSION['user_id'];

    $stmt = $conn->prepare("
        SELECT o.*, p.name 
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.user_id = ?
    ");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $orders = $stmt->get_result();
} else {
    $orders = $conn->query("
        SELECT o.*, u.name AS customer, p.name AS product
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN products p ON o.product_id = p.id
    ");
}
?>

<div class="page-wrapper">

  <div class="page-header">
    <div>
      <h2>Orders</h2>
      <p>Customer ordering system</p>
    </div>
  </div>

  <?php if (isCustomer()): ?>
  <div class="card">
    <div class="card-body">

      <form method="POST" action="order_create.php">

        <label class="form-label">Select Product</label>
        <select name="product_id" class="form-control">

          <?php
          $p = $conn->query("SELECT * FROM products");
          while ($prod = $p->fetch_assoc()):
          ?>
            <option value="<?= $prod['id'] ?>">
              <?= $prod['name'] ?>
            </option>
          <?php endwhile; ?>

        </select>

        <label class="form-label">Quantity</label>
        <input type="number" name="qty" class="form-control" min="1">

        <button class="btn btn-accent" style="margin-top:10px;">
          Place Order
        </button>

      </form>

    </div>
  </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body">

      <table class="data-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Qty</th>

            <?php if (!isCustomer()): ?>
              <th>Customer</th>
            <?php endif; ?>
          </tr>
        </thead>

        <tbody>
          <?php while ($row = $orders->fetch_assoc()): ?>
          <tr>
            <td><?= $row['name'] ?? $row['product'] ?></td>
            <td><?= $row['quantity'] ?></td>

            <?php if (!isCustomer()): ?>
              <td><?= $row['customer'] ?></td>
            <?php endif; ?>
          </tr>
          <?php endwhile; ?>
        </tbody>

      </table>

    </div>
  </div>

</div>