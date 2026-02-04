<?php
require_once __DIR__ . '/_header.php';
require_admin();  #لو المستخدم مو أدمن → اطلعه برا الصفحة
require_once __DIR__ . '/../includes/db.php';
$f=flash_get(); # تجيب رسالة مخزنة مؤقتًا مثل تم الحفظ تم الحذف
$total_logs=$conn->query("SELECT COUNT(*) c FROM login_logs")->fetch_assoc()['c'] ?? 0;

$total_sales=$conn->query("SELECT COUNT(*) c FROM sales_points")->fetch_assoc()['c'] ?? 0;

$total_prices=$conn->query("SELECT COUNT(*) c FROM prices")->fetch_assoc()['c'] ?? 0;

$latest=$conn->query("SELECT card_number, speed, created_at FROM login_logs ORDER BY id DESC LIMIT 8");
?>
<div class="card">
  <h2>لوحة التحكم</h2>
  <div class="muted">إدارة نقاط البيع والأسعار وعرض أحدث عمليات الدخول.</div>
  <?php if($f): ?><div class="hr"></div><div class="chip"><?php echo e($f['msg']); ?></div><?php endif; ?>
  <div class="hr"></div>
  
  <div class="kpi">
    <div class="box"><b><?php echo e($total_logs); ?></b><small>عمليات دخول</small></div>
    <div class="box"><b><?php echo e($total_sales); ?></b><small>نقاط بيع</small></div>
    <div class="box"><b><?php echo e($total_prices); ?></b><small>باقات أسعار</small></div>
  
  </div>
  <div class="hr"></div>
  <div class="row">
    <a class="btn" href="manage_prices.php">إدارة الأسعار</a>
    <a class="btn secondary" href="manage_sales.php">إدارة نقاط البيع</a>
    <a class="btn secondary" href="logs.php">سجل الدخول</a>
  </div>
</div>
<div class="card" style="margin-top:14px">
  <h3>أحدث عمليات الدخول</h3> #عنوان الجدول
  <table class="table">
    <thead><tr><th>الكرت</th><th>السرعة</th><th>الوقت</th></tr></thead>
    <tbody>
      <?php while($r=$latest->fetch_assoc()): ?>
        <tr><td><?php echo e($r['card_number']); ?></td><td><?php echo e($r['speed']); ?></td><td><?php echo e($r['created_at']); ?></td></tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
