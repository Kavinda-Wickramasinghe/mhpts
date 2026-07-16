<?php
ob_start();
include '../../init.php';
requireLogin();
$conn = dbConnect();

// Load parent modules
$parents = $conn->query("SELECT * FROM modules WHERE parent_id IS NULL")
    ->fetchAll(PDO::FETCH_ASSOC);

if ($_POST) {

    $module_name = trim($_POST['module_name'] ?? '');
    $url = !empty($_POST['url']) ? trim($_POST['url']) : NULL;
    $action = !empty($_POST['action']) ? $_POST['action'] : NULL;
    $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : NULL;
    $module_index = $_POST['module_index'] ?? 1;
    $ismenu = $_POST['ismenu'] ?? 1;

    // Main module should not have action
    if ($parent_id == NULL) {
        $action = NULL;
    }

    if ($module_name === '') {
        $error = "Module name is required";
    } else {
        $sql = "INSERT INTO modules
                (module_name, url, action, parent_id, module_index, ismenu)
                VALUES
                (:module_name, :url, :action, :parent_id, :module_index, :ismenu)";

        try {
            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':module_name', $module_name);
            $stmt->bindParam(':url', $url);
            $stmt->bindParam(':action', $action);
            $stmt->bindParam(':parent_id', $parent_id);
            $stmt->bindParam(':module_index', $module_index);
            $stmt->bindParam(':ismenu', $ismenu);

            $stmt->execute();

            header("Location: index.php?success=1");
            exit;
        } catch (PDOException $e) {
            $error = "Could not save module: " . $e->getMessage();
        }
    }
}
?>

<h3>Create Module</h3>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST">

    <!-- Module Name -->
    <div class="mb-3">
        <label class="form-label">Module Name</label>
        <input name="module_name" class="form-control" placeholder="Enter module name" required>
    </div>

    <!-- URL -->
    <div class="mb-3">
        <label class="form-label">URL</label>
        <input name="url" class="form-control" placeholder="e.g. modules/users/create.php">
    </div>

    <!-- Parent Module -->
    <div class="mb-3">
        <label class="form-label">Parent Module</label>
        <select name="parent_id" class="form-control">
            <option value="">-- Main Module --</option>
            <?php foreach ($parents as $p): ?>
                <option value="<?= $p['id'] ?>"><?= e($p['module_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Action -->
    <div class="mb-3">
        <label class="form-label">Action</label>
        <select name="action" class="form-control">
            <option value="">-- Select Action (Sub Modules Only) --</option>
            <option value="view">View</option>
            <option value="add">Add</option>
            <option value="edit">Edit</option>
            <option value="delete">Delete</option>
        </select>
    </div>



    <!-- Module Order -->
    <div class="mb-3">
        <label class="form-label">Menu Order</label>
        <input name="module_index" type="number" class="form-control" value="1">
    </div>

    <!-- Menu Visibility -->
    <div class="mb-3">
        <label class="form-label">Show in Sidebar Menu</label>
        <select name="ismenu" class="form-control">
            <option value="1">Yes (Visible)</option>
            <option value="0">No (Hidden)</option>
        </select>
    </div>

    <button class="btn btn-success">Save Module</button>

</form>

<!-- Optional UX Script -->
<script>
    document.querySelector('select[name="parent_id"]').addEventListener('change', function() {
        let actionField = document.querySelector('select[name="action"]');

        if (this.value === "") {
            actionField.value = "";
            actionField.disabled = true;
        } else {
            actionField.disabled = false;
        }
    });

    // Initial state
    document.querySelector('select[name="action"]').disabled = true;
</script>

<?php
$content = ob_get_clean();
include '../layout.php';
?>
