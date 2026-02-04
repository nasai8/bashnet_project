<?php
require_once __DIR__ . '/_header.php';
require_once __DIR__ . '/../includes/db.php';
if(is_admin()){ header('Location: dashboard.php'); exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u=trim($_POST['username'] ?? '');
  $p=trim($_POST['password'] ?? '');
  
  $stmt=$conn->prepare("SELECT id, username, password_sha256 FROM admins WHERE username=? LIMIT 1");
  
  $stmt->bind_param("s",$u); $stmt->execute();
  $row=$stmt->get_result()->fetch_assoc();
  if($row && hash('sha256',$p)===$row['password_sha256']){
    $_SESSION['admin_id']=$row['id']; $_SESSION['admin_user']=$row['username'];
    flash_set('ok','تم تسجيل الدخول للوحة الإدارة.'); header('Location: dashboard.php'); exit;
  }else{ flash_set('danger','بيانات الدخول غير صحيحة.'); }
}
$f=flash_get();
?>
<div class="card">
  <h2>تسجيل دخول الإدارة</h2>
  <div class="muted">البيانات الافتراضية: <b>admin</b> / <b>admin123</b></div>
  <?php if($f): ?><div class="hr"></div><div class="chip"><?php echo e($f['msg']); ?></div><?php endif; ?>
  <div class="hr"></div>
  <form method="POST">
    <input class="field" name="username" placeholder="اسم المستخدم" required>
    <div style="height:10px"></div>
    <input class="field" type="password" name="password" placeholder="كلمة المرور" required>
    <div style="height:12px"></div>
    <button class="btn" type="submit">دخول</button>
  </form>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
