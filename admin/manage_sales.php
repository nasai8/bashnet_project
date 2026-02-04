<?php
require_once __DIR__ . '/_header.php'; 
require_admin();
 require_once __DIR__ . '/../includes/db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $id=intval($_POST['id'] ?? 0); $name=trim($_POST['name'] ?? ''); $area=trim($_POST['area'] ?? ''); $phone=trim($_POST['phone'] ?? '');
  if($name===''||$area===''||$phone===''){ flash_set('danger','أدخل جميع الحقول.'); header('Location: manage_sales.php'); exit; }
  if($id>0){
    $stmt=$conn->prepare("UPDATE sales_points SET name=?, area=?, phone=? WHERE id=?"); $stmt->bind_param("sssi",$name,$area,$phone,$id); $stmt->execute(); flash_set('ok','تم تحديث نقطة البيع.');
  }else{
    $stmt=$conn->prepare("INSERT INTO sales_points (name, area, phone) VALUES (?,?,?)"); $stmt->bind_param("sss",$name,$area,$phone); $stmt->execute(); flash_set('ok','تمت إضافة نقطة بيع.');
  }
  header('Location: manage_sales.php'); exit;
}
if(isset($_GET['del'])){ $id=intval($_GET['del']); $stmt=$conn->prepare("DELETE FROM sales_points WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); flash_set('ok','تم حذف نقطة البيع.'); header('Location: manage_sales.php'); exit; }
$edit=null;
if(isset($_GET['edit'])){ $id=intval($_GET['edit']); $stmt=$conn->prepare("SELECT * FROM sales_points WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $edit=$stmt->get_result()->fetch_assoc(); }
$f=flash_get(); $res=$conn->query("SELECT * FROM sales_points ORDER BY name ASC");
?>
<div class="card">
  <h2>إدارة نقاط البيع</h2>
  <div class="row"><a class="btn secondary" href="dashboard.php">رجوع</a></div>
  <?php if($f): ?><div class="hr"></div><div class="chip"><?php echo e($f['msg']); ?></div><?php endif; ?>
  <div class="hr"></div>
  <form method="POST">
    <input type="hidden" name="id" value="<?php echo e($edit['id'] ?? 0); ?>">
    <div class="row">
      <input class="field" style="flex:1" name="name" placeholder="الاسم" value="<?php echo e($edit['name'] ?? ''); ?>" required>
      <input class="field" style="flex:1" name="area" placeholder="المنطقة" value="<?php echo e($edit['area'] ?? ''); ?>" required>
      <input class="field" style="flex:1" name="phone" placeholder="رقم التواصل" value="<?php echo e($edit['phone'] ?? ''); ?>" required>
    </div>
    <div style="height:12px"></div>
    <button class="btn" type="submit"><?php echo $edit ? 'تحديث' : 'إضافة'; ?></button>
    <?php if($edit): ?><a class="btn secondary" href="manage_sales.php">إلغاء</a><?php endif; ?>
  </form>
</div>
<div class="card" style="margin-top:14px">
  <h3>نقاط البيع الحالية</h3>
  <table class="table">
    <thead><tr><th>الاسم</th><th>المنطقة</th><th>الرقم</th><th>تحكم</th></tr></thead>
    <tbody>
      <?php while($s=$res->fetch_assoc()): ?>
        <tr>
          <td><?php echo e($s['name']); ?></td>
          <td><?php echo e($s['area']); ?></td>
          <td><?php echo e($s['phone']); ?></td>
          <td>
            <a class="btn secondary" style="padding:8px 10px" href="manage_sales.php?edit=<?php echo e($s['id']); ?>">تعديل</a>
            <a class="btn danger" style="padding:8px 10px" href="manage_sales.php?del=<?php echo e($s['id']); ?>" onclick="return confirm('حذف نقطة البيع؟')">حذف</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
