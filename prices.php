<?php
require_once 'includes/header.php';
require_once 'includes/db.php';
?>

<div class="hero">
  <div class="slider">
    <div class="slide active">باش نت <small>اتصال سريع وموثوق</small></div>
    <div class="slide">عروض يومية <small>اختر السرعة التي تناسبك</small></div>
    <div class="slide">دعم فني <small>إرشادات استخدام آمن</small></div>
  </div>
  <div class="ticker">
    <div class="label">إعلان</div>
    <div class="marquee"><span>مرحباً بك في شبكة باش نت — اختر سرعتك وسجّل دخولك بسهولة — نقاط بيع متعددة — دعم عبر واتساب واتصال مباشر</span></div>
  </div>
</div>

<div class="card" style="margin-top:14px">
  <div class="row" style="justify-content:space-between; align-items:center">
    <h2 style="margin:0">الأسعار</h2>
    <button class="btn" type="button">الأسعار الحالية</button>
  </div>
  <div class="muted" style="margin-top:8px">الجدول مرتبط بقاعدة البيانات ويمكن تعديله من لوحة الإدارة.</div>
  <div class="hr"></div>
  <table class="table">
    <thead><tr><th>الخطة (السعر)</th><th>الساعات</th><th>الميجا</th><th>الصلاحية</th></tr></thead>
    <tbody>
      <?php
        $res = $conn->query("SELECT price_riyal, hours_label, data_label, validity_label FROM prices ORDER BY price_riyal ASC");
        while($p = $res->fetch_assoc()):
      ?>
      <tr>
        <td><?php echo e($p['price_riyal']); ?> ريال</td>
        <td><?php echo e($p['hours_label']); ?></td>
        <td><?php echo e($p['data_label']); ?></td>
        <td><?php echo e($p['validity_label']); ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <div class="hr"></div>
  <div class="muted">ملاحظة: الأسعار قد تتغير حسب المنطقة والعروض.</div>
</div>
<?php require_once 'includes/footer.php'; ?>
