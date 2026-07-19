<?php
require_once __DIR__ . '/init.php'; requireAdminPermission('permissions.php'); $conn=dbConnect();
$roles=$conn->query('SELECT * FROM roles ORDER BY id')->fetchAll();
$roleId=(int)($_GET['role_id'] ?? $_POST['role_id'] ?? ($roles[0]['id'] ?? 0));
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $selected=array_unique(array_map('intval',$_POST['modules'] ?? []));
 $conn->beginTransaction();
 try { $conn->prepare('DELETE FROM role_permissions WHERE role_id=?')->execute([$roleId]); $ins=$conn->prepare('INSERT INTO role_permissions(role_id,module_id) VALUES(?,?)'); foreach($selected as $id) if($id>0)$ins->execute([$roleId,$id]); $conn->commit(); header('Location: permissions.php?role_id='.$roleId.'&saved=1'); exit; } catch(Throwable $e){$conn->rollBack(); throw $e;}
}
$modules=$conn->query('SELECT * FROM modules ORDER BY module_index,module_name')->fetchAll();
$stmt=$conn->prepare('SELECT module_id FROM role_permissions WHERE role_id=?');$stmt->execute([$roleId]);$allowed=array_map('intval',$stmt->fetchAll(PDO::FETCH_COLUMN));
$page_title='Permissions';include __DIR__.'/layout-header.php';
?>
<div class="page-header"><h1><i class="fas fa-key"></i> Role Permissions</h1><p>Select which admin modules each role can access.</p></div>
<?php if(isset($_GET['saved'])):?><div class="alert alert-success">Permissions saved.</div><?php endif; ?>
<form method="get" class="card card-body mb-3"><label class="form-label">Role</label><select class="form-control" name="role_id" onchange="this.form.submit()"><?php foreach($roles as $r):?><option value="<?= $r['id'] ?>" <?= $roleId==$r['id']?'selected':'' ?>><?= e($r['role_name']) ?></option><?php endforeach;?></select></form>
<form method="post" class="card"><div class="card-body"><?= csrf_field() ?><input type="hidden" name="role_id" value="<?= $roleId ?>"><div class="row"><?php foreach($modules as $m):?><div class="col-md-6 mb-2"><label class="border rounded p-3 d-block"><input type="checkbox" name="modules[]" value="<?= $m['id'] ?>" <?= in_array((int)$m['id'],$allowed,true)?'checked':'' ?>> <strong><?= e($m['module_name']) ?></strong><small class="d-block text-muted"><?= e($m['url'] ?? $m['module_url'] ?? '') ?></small></label></div><?php endforeach;?></div><button class="btn btn-primary">Save Permissions</button></div></form>
<?php include __DIR__.'/layout-footer.php'; ?>
