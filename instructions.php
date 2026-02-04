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

<div class="grid" style="margin-top:14px">
  <div class="card">
    <h2>خطوات سريعة لتسجيل الدخول</h2>
    <div class="hr"></div>
    <div class="row" style="flex-direction:column">
      <div class="card" style="margin:0; padding:12px"><b>1)</b> افتح الواي فاي واختر شبكة <b>باش نت</b></div>
      <div class="card" style="margin:0; padding:12px"><b>2)</b> أدخل رمز الكرت في خانة اسم المستخدم (رقم الكرت)</div>
      <div class="card" style="margin:0; padding:12px"><b>3)</b> اضغط تسجيل الدخول واستمتع بالتصفح</div>
    </div>
  </div>
  <div class="card">
    <h2>الأسئلة الشائعة</h2>
    <div class="hr"></div>
    <div class="accordion">
      <div class="q" onclick="toggleFaq('faq1')">1- ما العمل لو الكرت انتهى؟</div>
      <div class="a" id="faq1">اشترِ كرت جديد من أقرب نقطة بيع.</div>
      <div class="q" onclick="toggleFaq('faq2')">2- أقدر أنقل الكرت لجهاز آخر؟</div>
      <div class="a" id="faq2">إذا كان الكرت مقترن بجهازين، قد يتطلب تسجيل خروج من الجهاز الأول.</div>
      <div class="q" onclick="toggleFaq('faq3')">3- الاتصال بطيء ماذا أفعل؟</div>
      <div class="a" id="faq3">جرّب إعادة تشغيل الجهاز، اقترب من نقطة البث، وتأكد من عدم وجود تحميلات كبيرة.</div>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
