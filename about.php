<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) { 
  header("Location: login.php"); 
  exit; 
}

$page_title = "About";
include 'head.php';
?>

<?php include 'navbar.php'; ?>

<div class="page-wrapper">
  <div class="page-header">
    <div>
      <h2>About the <em>Project</em></h2>
      <p>A full-stack PHP inventory management system.</p>
    </div>
  </div>

  <div class="hero" style="padding:48px 56px; margin-bottom:32px;">
    <span class="hero-label">System Overview</span>
    <h1 style="font-size:2.6rem;">INVN<em>tory</em></h1>
    <p>This system demonstrates PHP OOP principles, MySQL relational databases, full CRUD operations, session-based authentication, and complete transaction workflow management — all in a clean, production-grade interface.</p>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <span class="stat-icon">🏗</span>
      <div class="stat-value" style="font-size:1.4rem;">PHP OOP</div>
      <div class="stat-label">Architecture</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🗄</span>
      <div class="stat-value" style="font-size:1.4rem;">MySQL</div>
      <div class="stat-label">Database</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🔐</span>
      <div class="stat-value" style="font-size:1.4rem;">Sessions</div>
      <div class="stat-label">Auth Method</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">♻️</span>
      <div class="stat-value" style="font-size:1.4rem;">Full CRUD</div>
      <div class="stat-label">Operations</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3>Core Features</h3></div>
    <div class="card-body" style="display:grid; grid-template-columns:1fr 1fr; gap:24px;">
      <div>
        <div style="font-weight:600; color:var(--nude-800); margin-bottom:8px;">📦 Inventory Management</div>
        <p style="color:var(--nude-600); font-size:0.9rem; line-height:1.7;">Add, update, and remove products with descriptions and live quantity tracking with low-stock warnings.</p>
      </div>
      <div>
        <div style="font-weight:600; color:var(--nude-800); margin-bottom:8px;">👥 Customer Directory</div>
        <p style="color:var(--nude-600); font-size:0.9rem; line-height:1.7;">Store and browse customer contact information including name, email, and phone number.</p>
      </div>
      <div>
        <div style="font-weight:600; color:var(--nude-800); margin-bottom:8px;">🛒 Order Processing</div>
        <p style="color:var(--nude-600); font-size:0.9rem; line-height:1.7;">Place orders linking customers to products, logged with the staff member who created them.</p>
      </div>
      <div>
        <div style="font-weight:600; color:var(--nude-800); margin-bottom:8px;">📊 Reporting</div>
        <p style="color:var(--nude-600); font-size:0.9rem; line-height:1.7;">Full transaction history with relational joins across customers, products, and users tables.</p>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>