<?php
ob_start();include __DIR__.'/../init.php';requireLogin();$rows=[];
if((int)$_SESSION['role_id']===4){$conn=dbconnect();$stmt=$conn->prepare('SELECT pr.* FROM progress_records pr JOIN clients c ON c.id=pr.client_id WHERE c.user_id=? ORDER BY pr.session_date DESC');$stmt->execute([$_SESSION['user_id']]);$rows=$stmt->fetchAll();}
?>
<div class="container-fluid"><h2 class="mb-4">My Progress</h2><div class="row g-3"><?php if(!$rows):?><div class="col-12"><div class="alert alert-info">Progress records will appear after your counselor adds a session update.</div></div><?php endif;?><?php foreach($rows as $r):?><div class="col-md-6"><div class="card shadow-sm h-100"><div class="card-body"><div class="d-flex justify-content-between"><h5><?=e($r['session_date'])?></h5><span class="badge bg-primary"><?=e($r['progress_level']??'Not rated')?></span></div><p><?=nl2br(e($r['notes']??''))?></p><small class="text-muted">Mood score: <?=e($r['mood_score']??'-')?> / 10</small></div></div></div><?php endforeach;?></div></div>
<?php $content=ob_get_clean();include __DIR__.'/layout-dashboard.php';?>
