<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdminLogin();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_plant'])) {
    $plant_id = (int)$_POST['plant_id'];
    
    // remove image file
    $stmt = $pdo->prepare("SELECT image FROM plants WHERE id = ?");
    $stmt->execute([$plant_id]);
    $img = $stmt->fetchColumn();
    if($img && file_exists("../uploads/" . $img)) {
        unlink("../uploads/" . $img);
    }
    
    $del = $pdo->prepare("DELETE FROM plants WHERE id = ?");
    $del->execute([$plant_id]);
    $msg = "<div class='toast show' style='position:relative; background: var(--danger);'>Plant Deleted!</div>";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_plant'])) {
    $category_id = (int)$_POST['category_id'];
    $name = sanitizeInput($_POST['name']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $desc = sanitizeInput($_POST['description']);
    $watering = sanitizeInput($_POST['watering']);
    $sunlight = sanitizeInput($_POST['sunlight']);
    $pot_size = sanitizeInput($_POST['pot_size']);
    
    $image_name = '';
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, $allowed)) {
            $image_name = time() . '_' . rand(100,999) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image_name);
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO plants (category_id, name, price, stock, image, description, watering, sunlight, pot_size) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$category_id, $name, $price, $stock, $image_name, $desc, $watering, $sunlight, $pot_size]);
    
    $msg = "<div class='toast show' style='position:relative; background: #10B981;'>Plant Added Successfully!</div>";
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
$plants = $pdo->query("SELECT p.*, c.category_name FROM plants p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="flex-between mb-2 border-bottom pb-1">
    <h1>Manage Plants</h1>
    <button onclick="document.getElementById('addPlantForm').style.display='block'" class="btn"><i class="fas fa-plus"></i> Add New Plant</button>
</div>

<?php if($msg) echo $msg . '<br>'; ?>

<!-- Add Plant Form (Hidden by default) -->
<div id="addPlantForm" class="card mb-2" style="padding: 2rem; display: <?php echo isset($_POST['add_plant']) && empty($msg) ? 'block' : 'none'; ?>;">
    <div class="flex-between mb-1 text-primary">
        <h3>Add New Plant</h3>
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('addPlantForm').style.display='none'" style="padding: 0.2rem 0.5rem;"><i class="fas fa-times"></i></button>
    </div>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group mb-1">
                <label>Plant Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group mb-1">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php foreach($categories as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group mb-1">
                <label>Price (₹)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="form-group mb-1">
                <label>Initial Stock</label>
                <input type="number" name="stock" class="form-control" required>
            </div>
        </div>
        
        <div class="form-group mb-1">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        
        <div class="grid-3" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <div class="form-group mb-1">
                <label>Watering Frequency</label>
                <input type="text" name="watering" class="form-control" placeholder="e.g. Twice a week">
            </div>
            <div class="form-group mb-1">
                <label>Sunlight Need</label>
                <input type="text" name="sunlight" class="form-control" placeholder="e.g. Indirect sunlight">
            </div>
            <div class="form-group mb-1">
                <label>Pot Size</label>
                <input type="text" name="pot_size" class="form-control" placeholder="e.g. 6 inches">
            </div>
        </div>

        <div class="form-group mb-1">
            <label>Plant Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        
        <button type="submit" name="add_plant" class="btn">Save Plant</button>
    </form>
</div>

<div class="card" style="padding: 1.5rem;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($plants as $p): ?>
                <tr>
                    <td><img src="<?php echo getPlantImage($p['image']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;"></td>
                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                    <td><?php echo htmlspecialchars($p['category_name']); ?></td>
                    <td>₹<?php echo number_format($p['price'], 2); ?></td>
                    <td>
                        <?php if($p['stock'] <= 5): ?>
                            <span style="color: var(--danger); font-weight: bold;"><?php echo $p['stock']; ?></span>
                        <?php else: ?>
                            <?php echo $p['stock']; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this plant?');">
                            <input type="hidden" name="plant_id" value="<?php echo $p['id']; ?>">
                            <button type="submit" name="delete_plant" class="btn btn-danger" style="padding: 0.3rem 0.6rem;"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($plants)) echo "<tr><td colspan='6' class='text-center'>No plants found.</td></tr>"; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
