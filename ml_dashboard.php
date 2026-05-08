<?php
/**
 * ml_dashboard.php
 * 
 * ML Dashboard — PT #4 Required Page
 * Displays machine learning insights derived from the database:
 *   • Customer classification (Frequent / Occasional / New)
 *   • Order predictions (will they order again?)
 *   • Product recommendations (most popular items)
 *   • Staff performance ranking
 *   • Inventory sentiment analysis (via Packagist package)
 */

include 'config.php'; // starts session and connects $conn

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ── Load OOP Classes ──────────────────────────────────
require_once 'classes/Database.php';
require_once 'classes/MLModel.php';

// Use the same $conn from config.php (procedural connection)
// This keeps it compatible with your existing codebase
$ml = new MLModel($conn);

// ── Run the ML Pipeline ───────────────────────────────

// Step 1: Get raw data from DB, grouped by customer
$customers = $ml->preprocessData();

// Step 2: Calculate thresholds (training)
$thresholds = $ml->trainModel($customers);

// Step 3: Classify each customer (prediction)
$classified = $ml->predict($customers, $thresholds);

// Step 4: Extra insights
$topCustomers    = $ml->getTopCustomers($classified, 3);
$recommendations = $ml->getProductRecommendations(5);
$staffInsights   = $ml->getStaffPerformance();

// Step 5: Sentiment analysis (only if package is installed)
$sentimentResult = null;
$productText     = $ml->getAllProductText();
if (!empty($productText)) {
    $sentimentResult = $ml->analyzeSentiment($productText);
}

// ── Count segments for summary cards ─────────────────
$segmentCounts = ['Frequent Buyer' => 0, 'Occasional Buyer' => 0, 'New / Rare Buyer' => 0];
foreach ($classified as $c) {
    if (isset($segmentCounts[$c['segment']])) {
        $segmentCounts[$c['segment']]++;
    }
}

$page_title = "ML Dashboard";
include 'head.php';
?>
<?php include 'navbar.php'; ?>

<div class="page-wrapper">

  <!-- Page Header -->
  <div class="page-header">
    <div>
      <h2>ML <em>Dashboard</em></h2>
      <p>Intelligent insights powered by data analysis — PT #4 Machine Learning Integration.</p>
    </div>
    <a href="dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
  </div>

  <!-- ── ML Method Explanation Card ── -->
  <div class="card" style="margin-bottom:24px; border-left:4px solid var(--accent);">
    <div class="card-header"><h3>ℹ️ How This ML Works</h3></div>
    <div class="card-body" style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px;">
      <div>
        <div style="font-weight:600; margin-bottom:6px;">📥 1. Data Input</div>
        <p style="font-size:0.88rem; color:var(--nude-600); line-height:1.7;">
          Raw order data is pulled from the MySQL database using SQL JOINs across 
          customers, orders, products, and users tables.
        </p>
      </div>
      <div>
        <div style="font-weight:600; margin-bottom:6px;">⚙️ 2. Model Processing</div>
        <p style="font-size:0.88rem; color:var(--nude-600); line-height:1.7;">
          A mean-based threshold classifier (similar to 1D k-means) groups customers 
          into 3 segments based on their order frequency.
        </p>
      </div>
      <div>
        <div style="font-weight:600; margin-bottom:6px;">📤 3. Output / Prediction</div>
        <p style="font-size:0.88rem; color:var(--nude-600); line-height:1.7;">
          Each customer receives a segment label and a re-order prediction. 
          Products and staff are ranked by activity volume.
        </p>
      </div>
    </div>
    <div class="card-body" style="padding-top:0; font-size:0.85rem; color:var(--nude-500);">
      📦 <strong>Packagist Package Used:</strong> 
      <code>davmixcool/php-sentiment-analyzer</code> — 
      install via <code>composer require davmixcool/php-sentiment-analyzer</code>
      <br>
      📐 <strong>Algorithm:</strong> Mean-threshold classification + frequency ranking + VADER sentiment analysis
    </div>
  </div>

  <!-- ── Segment Summary Cards ── -->
  <div class="stats-grid" style="margin-bottom:32px;">
    <div class="stat-card">
      <span class="stat-icon">🔥</span>
      <div class="stat-value"><?= $segmentCounts['Frequent Buyer'] ?></div>
      <div class="stat-label">Frequent Buyers</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🛒</span>
      <div class="stat-value"><?= $segmentCounts['Occasional Buyer'] ?></div>
      <div class="stat-label">Occasional Buyers</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🌱</span>
      <div class="stat-value"><?= $segmentCounts['New / Rare Buyer'] ?></div>
      <div class="stat-label">New / Rare Buyers</div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">📐</span>
      <div class="stat-value"><?= $thresholds['mean_orders'] ?></div>
      <div class="stat-label">Avg Orders / Customer</div>
    </div>
  </div>

  <!-- ── Customer Classification Table ── -->
  <div class="card" style="margin-bottom:32px;">
    <div class="card-header">
      <h3>👥 Customer Classification & Predictions</h3>
      <span class="badge badge-warm"><?= count($classified) ?> customers</span>
    </div>

    <?php if (empty($classified)): ?>
      <div class="card-body">
        <div class="empty-state">
          <span class="empty-state-icon">📊</span>
          <h3>No order data yet</h3>
          <p>Place some orders first so ML can analyze customer behavior.</p>
        </div>
      </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr>
            <th>Customer</th>
            <th>Orders</th>
            <th>Total Qty</th>
            <th>ML Segment</th>
            <th>Prediction</th>
            <th>Top Products</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($classified as $c): ?>
          <tr>
            <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
            <td><?= $c['order_count'] ?></td>
            <td><?= $c['total_qty'] ?></td>
            <td>
              <!-- Color-coded segment badge -->
              <span class="ml-badge <?= $c['badge'] ?>">
                <?= $c['icon'] ?> <?= $c['segment'] ?>
              </span>
            </td>
            <td style="font-size:0.85rem; color:var(--nude-600);">
              <?= $c['prediction'] ?>
            </td>
            <td style="font-size:0.82rem; color:var(--nude-500);">
              <?php
                // Show top 2 unique products this customer ordered
                $unique = array_unique($c['products']);
                echo htmlspecialchars(implode(', ', array_slice($unique, 0, 2)));
                if (count($unique) > 2) echo ' <em>+' . (count($unique) - 2) . ' more</em>';
              ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-bottom:32px;">

    <!-- ── Top 3 Customers ── -->
    <div class="card">
      <div class="card-header"><h3>🏆 Top 3 Customers (ML Ranked)</h3></div>
      <?php if (empty($topCustomers)): ?>
        <div class="card-body"><p style="color:var(--nude-500);">No data yet.</p></div>
      <?php else: ?>
      <div class="card-body" style="padding:0;">
        <?php foreach ($topCustomers as $i => $tc): ?>
        <div style="display:flex; align-items:center; gap:16px; padding:16px 24px; border-bottom:1px solid var(--nude-200);">
          <div style="font-size:1.6rem; min-width:36px; text-align:center;">
            <?= ['🥇','🥈','🥉'][$i] ?? '🏅' ?>
          </div>
          <div style="flex:1;">
            <div style="font-weight:600;"><?= htmlspecialchars($tc['name']) ?></div>
            <div style="font-size:0.82rem; color:var(--nude-500);">
              <?= $tc['order_count'] ?> orders · <?= $tc['total_qty'] ?> units total
            </div>
          </div>
          <span class="ml-badge <?= $tc['badge'] ?>"><?= $tc['icon'] ?> <?= $tc['segment'] ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- ── Staff Performance ── -->
    <div class="card">
      <div class="card-header"><h3>🧑‍💼 Staff Performance Insight</h3></div>
      <?php if (empty($staffInsights)): ?>
        <div class="card-body"><p style="color:var(--nude-500);">No data yet.</p></div>
      <?php else: ?>
      <div class="card-body" style="padding:0;">
        <?php foreach ($staffInsights as $i => $s): ?>
        <div style="display:flex; align-items:center; gap:16px; padding:16px 24px; border-bottom:1px solid var(--nude-200);">
          <div style="font-size:1.4rem; min-width:30px;"><?= $i === 0 ? '⭐' : '👤' ?></div>
          <div style="flex:1;">
            <div style="font-weight:600;"><?= htmlspecialchars($s['username']) ?></div>
            <div style="font-size:0.82rem; color:var(--nude-500);">
              <?= $s['orders_handled'] ?> orders handled · <?= $s['total_qty_processed'] ?> units processed
            </div>
          </div>
          <?php if ($i === 0): ?>
            <span class="ml-badge badge-high">🔥 Top Staff</span>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

  </div>

  <!-- ── Product Recommendations ── -->
  <div class="card" style="margin-bottom:32px;">
    <div class="card-header">
      <h3>📦 ML Product Recommendations</h3>
      <span style="font-size:0.82rem; color:var(--nude-500);">Most ordered — suggest restock or promote these</span>
    </div>
    <?php if (empty($recommendations)): ?>
      <div class="card-body"><div class="empty-state"><span class="empty-state-icon">📦</span><h3>No order data yet</h3></div></div>
    <?php else: ?>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead>
          <tr><th>Rank</th><th>Product</th><th>Times Ordered</th><th>Total Units Sold</th><th>Recommendation</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recommendations as $i => $r): ?>
          <tr>
            <td class="td-id">#<?= $i + 1 ?></td>
            <td><strong><?= htmlspecialchars($r['name']) ?></strong></td>
            <td><?= $r['order_count'] ?></td>
            <td><span class="qty-pill ok">✔ <?= $r['total_ordered'] ?></span></td>
            <td style="font-size:0.85rem; color:var(--nude-600);">
              <?php if ($i === 0): ?>
                🔥 Best seller — prioritize restocking
              <?php elseif ($i === 1): ?>
                📈 High demand — keep well stocked
              <?php elseif ($i === 2): ?>
                🛒 Consistent mover — monitor levels
              <?php else: ?>
                💡 Moderate demand
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- ── Sentiment Analysis (Packagist Package) ── -->
  <div class="card">
    <div class="card-header">
      <h3>🧠 Inventory Sentiment Analysis</h3>
      <span style="font-size:0.82rem; color:var(--nude-500);">
        Powered by <code>davmixcool/php-sentiment-analyzer</code> (Packagist)
      </span>
    </div>
    <div class="card-body">

      <?php if ($sentimentResult === null): ?>
        <!-- Package not yet installed — show install instructions -->
        <div style="background:var(--nude-100); border:1px dashed var(--nude-300); border-radius:12px; padding:24px;">
          <div style="font-weight:600; margin-bottom:8px;">📦 Package Not Yet Installed</div>
          <p style="color:var(--nude-600); font-size:0.9rem; margin-bottom:12px;">
            To enable sentiment analysis, install the Packagist package by running this command 
            in your project root folder:
          </p>
          <code style="background:#1e1e2e; color:#cdd6f4; padding:12px 20px; border-radius:8px; display:block; font-size:0.9rem;">
            composer require davmixcool/php-sentiment-analyzer
          </code>
          <p style="color:var(--nude-500); font-size:0.82rem; margin-top:12px;">
            Then add <code>require_once 'vendor/autoload.php';</code> to your config.php and reload this page.
          </p>
        </div>

      <?php else: ?>
        <!-- Package IS installed — show real results -->
        <p style="color:var(--nude-600); margin-bottom:20px; font-size:0.9rem;">
          Analyzing the text content of your product names and descriptions 
          to understand the overall tone of your inventory catalog.
        </p>

        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px;">
          <!-- Positive -->
          <div style="text-align:center; background:var(--nude-50); border-radius:12px; padding:20px;">
            <div style="font-size:2rem;">😊</div>
            <div style="font-size:1.4rem; font-weight:700; color:#2d6a4f;">
              <?= round($sentimentResult['pos'] * 100, 1) ?>%
            </div>
            <div style="color:var(--nude-600); font-size:0.85rem;">Positive</div>
          </div>

          <!-- Neutral -->
          <div style="text-align:center; background:var(--nude-50); border-radius:12px; padding:20px;">
            <div style="font-size:2rem;">😐</div>
            <div style="font-size:1.4rem; font-weight:700; color:#6b6b6b;">
              <?= round($sentimentResult['neu'] * 100, 1) ?>%
            </div>
            <div style="color:var(--nude-600); font-size:0.85rem;">Neutral</div>
          </div>

          <!-- Negative -->
          <div style="text-align:center; background:var(--nude-50); border-radius:12px; padding:20px;">
            <div style="font-size:2rem;">😟</div>
            <div style="font-size:1.4rem; font-weight:700; color:#9d0208;">
              <?= round($sentimentResult['neg'] * 100, 1) ?>%
            </div>
            <div style="color:var(--nude-600); font-size:0.85rem;">Negative</div>
          </div>
        </div>

        <p style="margin-top:16px; font-size:0.85rem; color:var(--nude-500);">
          ℹ️ A high positive/neutral score is good — it means your product catalog uses 
          clear, professional language. High negative scores may suggest wording to review.
        </p>
      <?php endif; ?>

    </div>
  </div>

</div><!-- end page-wrapper -->

<?php include 'footer.php'; ?>
