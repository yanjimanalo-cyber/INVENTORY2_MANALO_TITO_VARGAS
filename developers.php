<?php
/**
 * developers.php
 * Meet the Dev Team page (UPDATED WITH PROFILE IMAGES)
 */

require_once 'auth_admin.php';

$page_title = "Dev Team";
include 'head.php';
include 'navbar.php';
?>

<div class="page-wrapper">

  <div class="page-header">
    <div>
      <h2>Meet the <em>Dev Team</em></h2>
      <p>The group behind INVNtory — ITEL 203 Web Systems & Technologies.</p>
    </div>
  </div>

  <div class="hero" style="margin-bottom:36px;">
    <span class="hero-label">Group Project</span>
    <h1>Built by <em>Students</em> 👨‍💻</h1>
    <p>This system demonstrates PHP OOP, MySQL, session authentication, full CRUD, and ML integration using a Packagist package.</p>
  </div>

  <div class="dev-team-grid">

    <?php
    $members = [
      [
        'name' => 'Kerwin Vargaz',
        'role' => 'Project Lead & Backend Developer',
        'image' => 'assets/student2.jpg',
        'color_bg' => '#EBE9FD',
        'color_text' => '#4834B0',
        'color_dot' => '#6C5CE7',
        'contributions' => [
          'System architecture & OOP class design',
          'Database schema & SQL relationships',
          'Authentication (login, register, sessions)',
          'ML Dashboard integration (MLModel.php)',
        ],
        'quote' => '"Code is like humor. When you have to explain it, it\'s bad."',
      ],
      [
        'name' => 'Jerwin Tito',
        'role' => 'Frontend Developer & UI/UX',
        'image' => 'assets/student3.jpg',
        'color_bg' => '#D8F8F2',
        'color_text' => '#085041',
        'color_dot' => '#00B894',
        'contributions' => [
          'Full stylesheet design (styles.css)',
          'Responsive layout & navbar',
          'Dashboard, Products & Customers pages',
          'Role selector UI on register page',
        ],
        'quote' => '"Design is not just what it looks like. Design is how it works."',
      ],
      [
        'name' => 'Gian Karl Manalo',
        'role' => 'Full Stack Developer & QA',
        'image' => 'assets/student1.jpg',
        'color_bg' => '#FDECEA',
        'color_text' => '#7a3a10',
        'color_dot' => '#E17055',
        'contributions' => [
          'Orders & Reports module',
          'Customer portal (customer_orders.php)',
          'Composer & Packagist setup',
          'Deployment to InfinityFree & testing',
        ],
        'quote' => '"First, solve the problem. Then, write the code."',
      ],
    ];

    foreach ($members as $m): ?>

    <div class="dev-card">

      <!-- AVATAR WRAPPER (CENTER + ROUND) -->
      <div class="dev-avatar">

        <img src="<?= htmlspecialchars($m['image']) ?>"
             alt="<?= htmlspecialchars($m['name']) ?>"
             class="dev-photo">

        <!-- ================================
             📌 IMAGE SIZE CONTROL HERE:
             Change width/height in CSS below
             Example: 120px = default size
             ================================ -->
      </div>

      <div class="dev-name"><?= htmlspecialchars($m['name']) ?></div>

      <div class="dev-role" style="color:<?= $m['color_dot'] ?>;">
        <?= htmlspecialchars($m['role']) ?>
      </div>

      <ul class="dev-contributions">
        <?php foreach ($m['contributions'] as $contrib): ?>
        <li>
          <span class="dev-dot" style="background:<?= $m['color_dot'] ?>;"></span>
          <?= htmlspecialchars($contrib) ?>
        </li>
        <?php endforeach; ?>
      </ul>

      <div class="dev-quote">
        <?= htmlspecialchars($m['quote']) ?>
      </div>

    </div>

    <?php endforeach; ?>

  </div>

  <!-- PROJECT INFO -->
  <div class="card" style="margin-top:32px;">
    <div class="card-header"><h3>📋 Project Information</h3></div>

    <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:24px;">

      <div>
        <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:var(--nude-400);margin-bottom:6px;">Course</div>
        <div style="font-weight:700;">ITEL 203</div>
        <div style="font-size:0.85rem;color:var(--nude-500);">Web Systems & Technologies</div>
      </div>

      <div>
        <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:var(--nude-400);margin-bottom:6px;">Task</div>
        <div style="font-weight:700;">Group Performance Task #4</div>
        <div style="font-size:0.85rem;color:var(--nude-500);">ML Integration via Packagist</div>
      </div>

      <div>
        <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:var(--nude-400);margin-bottom:6px;">Tech Stack</div>
        <div style="font-weight:700;">PHP OOP · MySQL · Composer</div>
        <div style="font-size:0.85rem;color:var(--nude-500);">davmixcool/php-sentiment-analyzer</div>
      </div>

    </div>
  </div>

</div>

<?php include 'footer.php'; ?>