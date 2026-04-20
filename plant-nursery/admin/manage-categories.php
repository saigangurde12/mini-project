<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdminLogin();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_cat'])) {
        $cat_name = sanitizeInput($_POST['category_name']);
        if (!empty($cat_name)) {
            $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
            $stmt->execute([$cat_name]);
            $msg = "<div class='toast show' style='position:relative; background: #10B981;'>Category Added!</div>";
        }
    } elseif (isset($_POST['delete_cat'])) {
        $cat_id = (int)$_POST['category_id'];
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$cat_id]);
        $msg = "<div class='toast show' style='position:relative; background: var(--danger);'>Category Deleted!</div>";
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="flex-between mb-2 border-bottom pb-1">
    <h1>Manage Categories</h1>
</div>

<?php if($msg) echo $msg . '<br>'; ?>

<div class="grid-2" style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
    <!-- Add form -->
    <div class="card" style="padding: 1.5rem; height: fit-content;">
        <h3 class="mb-1 text-primary">Add New Category</h3>
        <form action="" method="POST">
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="category_name" class="form-control" required placeholder="e.g. Indoor Plants">
            </div>
            <button type="submit" name="add_cat" class="btn" style="width: 100%;">Add Category</button>
        </form>
    </div>

    <!-- List -->
    <div class="card" style="padding: 1.5rem;">
        <h3 class="mb-1 text-primary">Categories List</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th style="width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($categories as $c): ?>
                    <tr>
                        <td><?php echo $c['id']; ?></td>
                        <td><?php echo htmlspecialchars($c['category_name']); ?></td>
                        <td>
                            <form action="" method="POST" onsubmit="return confirm('Are you sure? Deleting this will delete all associated plants.');">
                                <input type="hidden" name="category_id" value="<?php echo $c['id']; ?>">
                                <button type="submit" name="delete_cat" class="btn btn-danger" style="padding: 0.3rem 0.6rem;"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($categories)) echo "<tr><td colspan='3'>No categories found.</td></tr>"; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
