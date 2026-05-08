<?php
/**
 * update.php — Edit Product (ADMIN ONLY)
 */

require_once 'auth_admin.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $qty  = intval($_POST['quantity']);

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, quantity=? WHERE id=?");
    $stmt->bind_param("ssii", $name, $desc, $qty, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = $conn->error;
    }
}

$page_title = "Edit Product";
include 'head.php';
include 'navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <div>
      <h2>Edit <em>Product</em></h2>
      <p>Modify product details.</p>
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
        <input type="text" name="name" class="form-control"
               value="<?= htmlspecialchars($row['name']) ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"><?= htmlspecialchars($row['description']) ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control"
               value="<?= $row['quantity'] ?>" min="0" required>
      </div>

      <button type="submit" name="update" class="btn btn-primary">
        Update Product
      </button>

    </form>
  </div>
</div>

<?php include 'footer.php'; ?>