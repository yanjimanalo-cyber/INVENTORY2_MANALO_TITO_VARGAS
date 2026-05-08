<?php
require_once 'auth_admin.php'; // blocks customers, requires admin role

$success = '';

if (isset($_POST['add'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $stmt = $conn->prepare("INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sss", $name, $email, $phone);
        if ($stmt->execute()) {
            $success = "Customer added successfully!";
        } else {
            $error = $stmt->error;
        }
    } else {
        $error = $conn->error;
    }
}

$result = $conn->query("SELECT * FROM customers ORDER BY id DESC");

$page_title = "Customers";
include 'head.php';
?>
<?php include 'navbar.php'; ?>

<div class="page-wrapper">
  <div class="page-header">
    <div>
      <h2>Customer <em>Directory</em></h2>
      <p>All registered customers — including those who signed up via the Customer portal.</p>
    </div>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success">✔ <?= $success ?></div>
  <?php endif; ?>
  <?php if (isset($error)): ?>
    <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <!-- Add Customer Form (for manually adding customers) -->
  <div class="card" style="margin-bottom:28px;">
    <div class="card-header"><h3>Add New Customer Manually</h3></div>
    <div class="card-body">
      <form method="POST">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Customer name" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="email@example.com">
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" placeholder="+63 9XX XXX XXXX">
          </div>
        </div>
        <button type="submit" name="add" class="btn btn-accent">＋ Add Customer</button>
      </form>
    </div>
  </div>

  <!-- Customer Table -->
  <div class="card">
    <div class="card-header">
      <h3>All Customers</h3>
      <span class="badge badge-warm"><?= $result ? $result->num_rows : 0 ?> records</span>
    </div>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Account</th></tr>
        </thead>
        <tbody>
          <?php if (!$result || $result->num_rows === 0): ?>
          <tr><td colspan="5">
            <div class="empty-state">
              <span class="empty-state-icon">👥</span>
              <h3>No customers yet</h3>
              <p>Add manually above, or customers will appear here when they register.</p>
            </div>
          </td></tr>
          <?php else: ?>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td class="td-id">#<?= $row['id'] ?></td>
            <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td>
              <?php if (!empty($row['user_id'])): ?>
                <span class="qty-pill ok">✔ Has account</span>
              <?php else: ?>
                <span class="qty-pill" style="background:var(--nude-100);color:var(--nude-500);">— Manual entry</span>
              <?php endif; ?>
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
