<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
?>

<!doctype html>

<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>لوحة الإدارة - <?php echo e(APP_NAME); ?></title>
 
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
 
<div class="container">
    <div class="topbar">
      <div class="brand">
        <div class="logo">⚡</div>
        <div>
          <div style="font-size:16px">لوحة الإدارة</div>
          <div class="badge"><?php echo e(APP_NAME); ?></div>
        </div>
      </div>
      <div class="row">
        <a class="btn secondary" href="../index.php">الموقع</a>
        <?php if(is_admin()): ?><a class="btn danger" href="logout.php">تسجيل خروج</a><?php endif; ?>
      </div>
    </div>
