<?php
/**
 * create.php — Add Product (ADMIN ONLY)
 */

require_once 'auth_admin.php';

$page_title = "Add Product";
include 'head.php';
include 'navbar.php';

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $qty  = intval($_POST['quantity']);

    $stmt = $conn->prepare("INSERT INTO products (name, description, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $desc, $qty);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = $conn->error;
    }
}
?>

<div class="page-wrapper">
  <div class="page-header">
    <div>
      <h2>Add <em>Product</em></h2>
      <p>Create new inventory item.</p>
    </div>
    <a href="index.php" class="btn btn-outline">← Back</a>
  </div>

  <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="form-card">
    <form method="POST">

      <div class="form-group">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" min="0" required>
      </div>

      <button type="submit" name="submit" class="btn btn-accent">
        Save Product
      </button>

    </form>
  </div>
</div>

<?php include 'footer.php'; ?>