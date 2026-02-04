<?php
require_once __DIR__ . '/_header.php'; require_admin(); require_once __DIR__ . '/../includes/db.php';
$res=$conn->query("SELECT id, card_number, speed, ip_address, created_at FROM login_logs ORDER BY id DESC LIMIT 200");
?>
<div class="card">
  <h2>سجل الدخول</h2>
  <div class="row"><a class="btn secondary" href="dashboard.php">رجوع</a></div>
  <div class="hr"></div>
  <table class="table">
    <thead><tr><th>#</th><th>الكرت</th><th>السرعة</th><th>IP</th><th>الوقت</th></tr></thead>
    <tbody>
      <?php while($r=$res->fetch_assoc()): ?>
        <tr><td><?php echo e($r['id']); ?></td><td><?php echo e($r['card_number']); ?></td><td><?php echo e($r['speed']); ?></td><td><?php echo e($r['ip_address']); ?></td><td><?php echo e($r['created_at']); ?></td></tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
