<?php
ob_start();include __DIR__.'/../init.php';requireLogin();$rows=[];
if((int)$_SESSION['role_id']===4){$conn=dbconnect();$stmt=$conn->prepare('SELECT t.*,ta.completed_at FROM task_assignments ta JOIN tasks t ON t.id=ta.task_id JOIN clients c ON c.id=ta.client_id WHERE c.user_id=? ORDER BY t.due_date,t.id');$stmt->execute([$_SESSION['user_id']]);$rows=$stmt->fetchAll();}
?>
<div class="container-fluid"><h2 class="mb-4">Tasks</h2><div class="card shadow-sm"><div class="card-body p-0"><table class="table mb-0"><thead><tr><th>Task</th><th>Due date</th><th>Status</th></tr></thead><tbody><?php if(!$rows):?><tr><td colspan="3" class="text-center py-4 text-muted">No tasks have been assigned.</td></tr><?php endif;?><?php foreach($rows as $r):?><tr><td><strong><?=e($r['title'])?></strong><small class="d-block text-muted"><?=e($r['description'])?></small></td><td><?=e($r['due_date']??'-')?></td><td><?=e($r['completed_at']?'Completed':$r['status'])?></td></tr><?php endforeach;?></tbody></table></div></div></div>
<?php $content=ob_get_clean();include __DIR__.'/layout-dashboard.php';?>
