<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e(APP_NAME); ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script defer src="assets/js/app.js"></script>
</head>
<body>
  <div class="container">
    <div class="topbar">
      <div class="brand">
        <div class="logo">⚡</div>
        <div>
          <div style="font-size:16px"><?php echo e(APP_NAME); ?></div>
          <div class="badge">شبكة</div>
        </div>
      </div>
      <div class="chips">
        <div class="chip">Wi‑Fi Hotspot</div>
        <div class="chip">سرعات متعددة</div>
        <div class="chip">دعم فني</div>
      </div>
    </div>
