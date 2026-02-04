<?php
require_once __DIR__ . '/_header.php';
 require_admin();
  require_once __DIR__ . '/../includes/db.php';\

if($_SERVER['REQUEST_METHOD']==='POST'){
  $id=intval($_POST['id'] ?? 0); 
  $price=intval($_POST['price_riyal'] ?? 0);
  $hours=trim($_POST['hours_label'] ?? ''); $data=trim($_POST['data_label'] ?? '');
  $validity=trim($_POST['validity_label'] ?? '');
  if($price<=0||$hours===''||$data===''||$validity===''){ flash_set('danger','أدخل جميع الحقول بشكل صحيح.'); header('Location: manage_prices.php'); exit; }
  if($id>0){
    $stmt=$conn->prepare("UPDATE prices SET price_riyal=?, hours_label=?, data_label=?, validity_label=? WHERE id=?");
    $stmt->bind_param("isssi",$price,$hours,$data,$validity,$id); $stmt->execute(); flash_set('ok','تم تحديث الباقة.');
  }else{
    $stmt=$conn->prepare("INSERT INTO prices (price_riyal, hours_label, data_label, validity_label) VALUES (?,?,?,?)");
    $stmt->bind_param("isss",$price,$hours,$data,$validity); $stmt->execute(); flash_set('ok','تمت إضافة باقة جديدة.');
  }
  header('Location: manage_prices.php'); exit;
}
if(isset($_GET['del'])){ $id=intval($_GET['del']); $stmt=$conn->prepare("DELETE FROM prices WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); flash_set('ok','تم حذف الباقة.'); header('Location: manage_prices.php'); exit; }
$edit=null;
if(isset($_GET['edit'])){ $id=intval($_GET['edit']); $stmt=$conn->prepare("SELECT * FROM prices WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $edit=$stmt->get_result()->fetch_assoc(); }
$f=flash_get(); $res=$conn->query("SELECT * FROM prices ORDER BY price_riyal ASC");
?>
<div class="card">
  <h2>إدارة الأسعار</h2>
  <div class="row"><a class="btn secondary" href="dashboard.php">رجوع</a></div>
  <?php if($f): ?><div class="hr"></div><div class="chip"><?php echo e($f['msg']); ?></div><?php endif; ?>
  <div class="hr"></div>
  <form method="POST">
    <input type="hidden" name="id" value="<?php echo e($edit['id'] ?? 0); ?>">
    <div class="row">
      <input class="field" style="flex:1" name="price_riyal" type="number" placeholder="السعر (ريال)" value="<?php echo e($edit['price_riyal'] ?? ''); ?>" required>
      <input class="field" style="flex:1" name="hours_label" placeholder="الساعات" value="<?php echo e($edit['hours_label'] ?? ''); ?>" required>
    </div>
    <div style="height:10px"></div>
    <div class="row">
      <input class="field" style="flex:1" name="data_label" placeholder="الميجا/الجيجا" value="<?php echo e($edit['data_label'] ?? ''); ?>" required>
      <input class="field" style="flex:1" name="validity_label" placeholder="الصلاحية" value="<?php echo e($edit['validity_label'] ?? ''); ?>" required>
    </div>
    <div style="height:12px"></div>
    <button class="btn" type="submit"><?php echo $edit ? 'تحديث' : 'إضافة'; ?></button>
    <?php if($edit): ?><a class="btn secondary" href="manage_prices.php">إلغاء</a><?php endif; ?>
  </form>
</div>
<div class="card" style="margin-top:14px">
  <h3>الباقات الحالية</h3>
  <table class="table">
    <thead><tr><th>السعر</th><th>الساعات</th><th>الميجا</th><th>الصلاحية</th><th>تحكم</th></tr></thead>
    <tbody>
      <?php while($p=$res->fetch_assoc()): ?>
        <tr>
          <td><?php echo e($p['price_riyal']); ?> ريال</td>
          <td><?php echo e($p['hours_label']); ?></td>
          <td><?php echo e($p['data_label']); ?></td>
          <td><?php echo e($p['validity_label']); ?></td>
          <td>
            <a class="btn secondary" style="padding:8px 10px" href="manage_prices.php?edit=<?php echo e($p['id']); ?>">تعديل</a>
            <a class="btn danger" style="padding:8px 10px" href="manage_prices.php?del=<?php echo e($p['id']); ?>" onclick="return confirm('حذف الباقة؟')">حذف</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
