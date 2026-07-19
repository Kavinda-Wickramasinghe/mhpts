<?php
require_once __DIR__.'/init.php'; requireAdminPermission('roles.php'); $conn=dbConnect(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $action=$_POST['form_action']??'';
 try{
  if($action==='save'){
   $id=(int)($_POST['id']??0);$name=trim($_POST['role_name']??'');$description=trim($_POST['description']??'');
   if($name==='')throw new RuntimeException('Role name is required.');
   if($id){$conn->prepare('UPDATE roles SET role_name=?,description=? WHERE id=?')->execute([$name,$description?:null,$id]);}
   else{$conn->prepare('INSERT INTO roles(role_name,description) VALUES(?,?)')->execute([$name,$description?:null]);}
  }elseif($action==='delete'){
   $id=(int)$_POST['id']; if(in_array($id,[1,2,4],true))throw new RuntimeException('Core roles cannot be deleted.');
   $s=$conn->prepare('SELECT COUNT(*) FROM users WHERE role_id=?');$s->execute([$id]);if($s->fetchColumn())throw new RuntimeException('This role is assigned to users.');
   $conn->prepare('DELETE FROM roles WHERE id=?')->execute([$id]);
  }
  header('Location: roles.php');exit;
 }catch(Throwable $e){$error=$e->getMessage();}
}
$edit=null;if(isset($_GET['edit'])){$s=$conn->prepare('SELECT * FROM roles WHERE id=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$roles=$conn->query('SELECT r.*,COUNT(u.id) user_count FROM roles r LEFT JOIN users u ON u.role_id=r.id GROUP BY r.id ORDER BY r.id')->fetchAll();
$page_title='Roles';include __DIR__.'/layout-header.php';
?>
<div class="page-header"><h1><i class="fas fa-lock"></i> Roles Management</h1></div><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<div class="row"><div class="col-md-5"><div class="card"><div class="card-header"><?=$edit?'Edit':'Add'?> Role</div><div class="card-body"><form method="post"><?=csrf_field()?><input type="hidden" name="form_action" value="save"><input type="hidden" name="id" value="<?=(int)($edit['id']??0)?>"><div class="mb-3"><label class="form-label">Role name</label><input class="form-control" name="role_name" required value="<?=e($edit['role_name']??'')?>"></div><div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description"><?=e($edit['description']??'')?></textarea></div><button class="btn btn-primary">Save Role</button></form></div></div></div>
<div class="col-md-7"><div class="card"><div class="card-body p-0"><table class="table"><thead><tr><th>Role</th><th>Users</th><th>Actions</th></tr></thead><tbody><?php foreach($roles as $r):?><tr><td><strong><?=e($r['role_name'])?></strong><small class="d-block text-muted"><?=e($r['description']??'')?></small></td><td><?=$r['user_count']?></td><td><a class="btn btn-sm btn-primary" href="?edit=<?=$r['id']?>">Edit</a> <a class="btn btn-sm btn-info" href="permissions.php?role_id=<?=$r['id']?>">Permissions</a><?php if(!in_array((int)$r['id'],[1,2,4],true)):?> <form method="post" class="d-inline" onsubmit="return confirmDelete('this role')"><?=csrf_field()?><input type="hidden" name="form_action" value="delete"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-sm btn-danger">Delete</button></form><?php endif;?></td></tr><?php endforeach;?></tbody></table></div></div></div></div>
<?php include __DIR__.'/layout-footer.php';?>
