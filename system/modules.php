<?php
require_once __DIR__ . '/init.php';
requireAdminPermission('modules.php');
$conn = dbConnect();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['form_action'] ?? '';
    try {
        if ($action === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['module_name'] ?? '');
            $url = trim($_POST['url'] ?? '');
            $parent = (int)($_POST['parent_id'] ?? 0) ?: null;
            $moduleAction = trim($_POST['action'] ?? '') ?: null;
            $index = (int)($_POST['module_index'] ?? 0);
            $ismenu = isset($_POST['ismenu']) ? 1 : 0;
            if ($name === '') throw new RuntimeException('Module name is required.');
            if ($id && $parent === $id) throw new RuntimeException('A module cannot be its own parent.');
            if ($id) {
                $stmt = $conn->prepare('UPDATE modules SET module_name=?, url=?, module_url=?, parent_id=?, action=?, module_index=?, ismenu=? WHERE id=?');
                $stmt->execute([$name, $url ?: null, $url ?: null, $parent, $moduleAction, $index, $ismenu, $id]);
            } else {
                $stmt = $conn->prepare('INSERT INTO modules (module_name,url,module_url,parent_id,action,module_index,ismenu) VALUES (?,?,?,?,?,?,?)');
                $stmt->execute([$name, $url ?: null, $url ?: null, $parent, $moduleAction, $index, $ismenu]);
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $stmt = $conn->prepare('SELECT COUNT(*) FROM modules WHERE parent_id=?');
            $stmt->execute([$id]);
            if ($stmt->fetchColumn()) throw new RuntimeException('Delete child modules first.');
            $stmt = $conn->prepare('DELETE FROM modules WHERE id=?');
            $stmt->execute([$id]);
        }
        header('Location: ' . SYS_URL . 'modules.php'); exit;
    } catch (Throwable $e) { $error = $e->getMessage(); }
}

$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $conn->prepare('SELECT * FROM modules WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit = $stmt->fetch();
}
$modules = $conn->query('SELECT m.*, p.module_name parent_name FROM modules m LEFT JOIN modules p ON p.id=m.parent_id ORDER BY m.module_index,m.module_name')->fetchAll();
$parents = array_filter($modules, fn($m) => empty($m['parent_id']));
$page_title = 'Modules'; include __DIR__ . '/layout-header.php';
?>
<div class="page-header"><h1><i class="fas fa-cube"></i> Modules Management</h1><p>Configure admin features and navigation permissions.</p></div>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="row"><div class="col-lg-5"><div class="card"><div class="card-header"><?= $edit ? 'Edit' : 'Add' ?> Module</div><div class="card-body">
<form method="post"><?= csrf_field() ?><input type="hidden" name="form_action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
<div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="module_name" required value="<?= e($edit['module_name'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">URL</label><input class="form-control" name="url" placeholder="users.php" value="<?= e($edit['url'] ?? $edit['module_url'] ?? '') ?>"></div>
<div class="mb-3"><label class="form-label">Parent</label><select class="form-control" name="parent_id"><option value="">Top level</option><?php foreach($parents as $p): if (($edit['id'] ?? 0)==$p['id']) continue; ?><option value="<?= $p['id'] ?>" <?= ($edit['parent_id'] ?? null)==$p['id']?'selected':'' ?>><?= e($p['module_name']) ?></option><?php endforeach; ?></select></div>
<div class="row"><div class="col"><label class="form-label">Action</label><input class="form-control" name="action" value="<?= e($edit['action'] ?? '') ?>"></div><div class="col"><label class="form-label">Order</label><input type="number" class="form-control" name="module_index" value="<?= (int)($edit['module_index'] ?? count($modules)+1) ?>"></div></div>
<div class="form-check my-3"><input class="form-check-input" type="checkbox" name="ismenu" id="ismenu" <?= !isset($edit['ismenu']) || $edit['ismenu'] ? 'checked':'' ?>><label class="form-check-label" for="ismenu">Show in menu</label></div>
<button class="btn btn-primary">Save Module</button><?php if($edit): ?><a class="btn btn-secondary" href="modules.php">Cancel</a><?php endif; ?></form></div></div></div>
<div class="col-lg-7"><div class="card"><div class="card-body p-0"><table class="table"><thead><tr><th>Name</th><th>URL</th><th>Parent</th><th>Actions</th></tr></thead><tbody><?php foreach($modules as $m): ?><tr><td><?= e($m['module_name']) ?></td><td><?= e($m['url'] ?? $m['module_url'] ?? '-') ?></td><td><?= e($m['parent_name'] ?? '-') ?></td><td><a class="btn btn-sm btn-primary" href="?edit=<?= $m['id'] ?>">Edit</a> <form class="d-inline" method="post" onsubmit="return confirmDelete('this module')"><?= csrf_field() ?><input type="hidden" name="form_action" value="delete"><input type="hidden" name="id" value="<?= $m['id'] ?>"><button class="btn btn-sm btn-danger">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div></div></div></div>
<?php include __DIR__ . '/layout-footer.php'; ?>
