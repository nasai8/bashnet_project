<?php
require_once 'includes/header.php';
require_once 'includes/helpers.php';
$f = flash_get();
$card = $_SESSION['card_number'] ?? '—';
$speed = $_SESSION['speed'] ?? '—';
?>
<div class="hero">
  <div class="slider" style="height:auto; padding:20px; background:linear-gradient(135deg,#0b3d7a,#0a6cb0)">
    <div style="font-size:22px;font-weight:900">تم تسجيل الدخول ✅</div>
    <div class="muted" style="margin-top:8px">هذا نجاح تجريبي للمشروع (ليس بوابة راوتر حقيقية).</div>
  </div>
</div>
<div class="card" style="margin-top:14px">
  <?php if($f): ?><div class="chip" style="border-color:rgba(61,242,155,.45); color:var(--ok)"><?php echo e($f['msg']); ?></div><?php endif; ?>
  <div class="hr"></div>
  <div class="row">
    <div class="chip">رقم الكرت: <b><?php echo e($card); ?></b></div>
    <div class="chip">السرعة: <b><?php echo e($speed); ?></b></div>
  </div>
  <div class="hr"></div>
  <a class="btn" href="index.php">رجوع للرئيسية</a>
</div>
<?php require_once 'includes/footer.php'; ?>
