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
  <h2>نقاط البيع</h2>
  <div class="muted">ابحث بالاسم أو المنطقة أو الرقم.</div>
  <div class="hr"></div>
  <input id="salesSearch" class="field" placeholder="بحث..." oninput="filterSales()">
  <div class="hr"></div>
  <table class="table">
    <thead><tr><th>الاسم</th><th>المنطقة</th><th>التواصل</th></tr></thead>
    <tbody>
      <?php
        $res = $conn->query("SELECT id, name, area, phone FROM sales_points ORDER BY name ASC");
        while($row = $res->fetch_assoc()):
          $hay = $row['name'].' '.$row['area'].' '.$row['phone'];
      ?>
      <tr data-sale-row data-hay="<?php echo e($hay); ?>">
        <td><?php echo e($row['name']); ?></td>
        <td><?php echo e($row['area']); ?></td>
        <td>
          <a class="btn" style="padding:8px 10px; border-radius:12px" href="tel:<?php echo e($row['phone']); ?>">اتصال</a>
          <a class="btn secondary" style="padding:8px 10px; border-radius:12px" href="sms:<?php echo e($row['phone']); ?>">رسالة</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require_once 'includes/footer.php'; ?>
