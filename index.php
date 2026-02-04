<?php require_once 'includes/header.php'; ?>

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

<div class="grid">
  <div class="card">
    <h2>تسجيل الدخول</h2>
    <div class="muted">اختر سرعة الإنترنت ثم أدخل رقم الكرت واضغط تسجيل الدخول.</div>
    <div class="hr"></div>

    <form id="loginForm" method="POST" action="login_action.php">
      <div class="speed-options" style="margin-bottom:12px">
        <label class="speed"><input type="radio" name="speed" value="متوسطة" required><b>سرعة متوسطة</b><small>مناسبة للتصفح</small></label>
        <label class="speed"><input type="radio" name="speed" value="اقتصادية" required><b>سرعة اقتصادية</b><small>استهلاك أقل</small></label>
        <label class="speed"><input type="radio" name="speed" value="فائقة" required><b>سرعة فائقة</b><small>تحميل أسرع</small></label>
        <label class="speed"><input type="radio" name="speed" value="عالية" required><b>سرعة عالية</b><small>فيديو أفضل</small></label>
        <label class="speed"><input type="radio" name="speed" value="ألعاب أونلاين" required><b>ألعاب أونلاين</b><small>زمن استجابة أقل</small></label>
      </div>

      <input id="cardNumber" class="field" name="card_number" placeholder="أدخل رقم الكرت" required maxlength="10" pattern="\d{10}" inputmode="numeric" oninput="validateCard(this)" autocomplete="off">
      <div class="row" style="align-items:center; justify-content:space-between; margin-top:10px">
        <label class="muted" style="display:flex; align-items:center; gap:8px">
          <input id="rememberCard" type="checkbox" onchange="onRememberToggle()" style="transform:scale(1.1)">
          حفظ رمز الكرت والسرعة
        </label>
        <button class="btn" type="submit">تسجيل الدخول</button>
      </div>
    </form>

    <div class="hr"></div>
        <h3>آخر 3 كروت</h3>
    <div class="chips">
      <?php
        require_once 'includes/db.php';
        $sk = $_SESSION['session_key'];
        $stmt = $conn->prepare("SELECT card_number, speed FROM login_logs WHERE session_key = ? ORDER BY id DESC LIMIT 3");
        $stmt->bind_param("s", $sk);
        $stmt->execute();
        $res = $stmt->get_result();

        if($res->num_rows > 0){
          while($row = $res->fetch_assoc()){
            $sp = $row['speed'] ? (' — سرعة: <b>' . e($row['speed']) . '</b>') : '';
            echo '<div class="chip">كرت: <b>' . e($row['card_number']) . '</b>' . $sp . '</div>';
          }
        }else{
          echo '<div class="muted">لا يوجد كروت محفوظة بعد.</div>';
        }
      ?>
    </div>

  </div>

  <div class="card">
    <h3>معلومات سريعة</h3>
    <div class="muted">تسجيل الدخول هنا يسجل العملية في قاعدة البيانات لعرضها في لوحة الإدارة.</div>
    <div class="hr"></div>
    <div class="kpi">
      <div class="box"><b>سرعات</b><small>5 خيارات</small></div>
      <div class="box"><b>نقاط بيع</b><small>بحث + اتصال/رسائل</small></div>
      <div class="box"><b>لوحة تحكم</b><small>إدارة الأسعار ونقاط البيع</small></div>
    </div>
    <div class="hr"></div>
    <a class="btn secondary" href="admin/login.php">الدخول للوحة الإدارة</a>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
