<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Filter Variables
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : '';
$sort = isset($_GET['sort']) ? sanitizeInput($_GET['sort']) : '';

// Base query
$query = "SELECT * FROM plants WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND name LIKE ?";
    $params[] = "%$search%";
}

if ($category_id) {
    $query .= " AND category_id = ?";
    $params[] = $category_id;
}

if ($sort == 'price_asc') {
    $query .= " ORDER BY price ASC";
} elseif ($sort == 'price_desc') {
    $query .= " ORDER BY price DESC";
} else {
    $query .= " ORDER BY created_at DESC";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$plants = $stmt->fetchAll();

// Fetch all categories for filter sidebar
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC");
$all_categories = $cat_stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container" style="padding: 2rem 0;">
    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
        
        <!-- Sidebar Filters -->
        <aside style="width: 250px; flex-shrink: 0;">
            <div class="card" style="padding: 1.5rem;">
                <h3 class="mb-1 text-primary">Filters</h3>
                
                <form action="plants.php" method="GET">
                    <div class="form-group">
                        <label>Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Plant name..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>

                    <div class="form-group mt-1">
                        <label>Category</label>
                        <select name="category" class="form-control">
                            <option value="">All Categories</option>
                            <?php foreach($all_categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mt-1">
                        <label>Sort By</label>
                        <select name="sort" class="form-control">
                            <option value="">Latest</option>
                            <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                        </select>
                    </div>

                    <button type="submit" class="btn mt-1" style="width: 100%;">Apply</button>
                    <a href="plants.php" class="btn btn-secondary mt-1 text-center" style="width: 100%; display:block;">Clear Filters</a>
                </form>
            </div>
        </aside>

        <!-- Product Grid -->
        <div style="flex: 1;">
            <h2 class="mb-2">Our Plants <?php echo count($plants) > 0 ? "(".count($plants).")" : ""; ?></h2>
            
            <?php if(empty($plants)): ?>
                <div class="card text-center" style="padding: 3rem;">
                    <i class="fas fa-leaf text-muted" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3 class="text-muted">No plants found matching your criteria.</h3>
                </div>
            <?php else: ?>
                <div class="grid-3">
                    <?php foreach($plants as $plant): ?>
                    <div class="card plant-card">
                        <img src="<?php echo getPlantImage($plant['image']); ?>" alt="<?php echo htmlspecialchars($plant['name']); ?>" class="card-img">
                        <div class="card-body">
                            <h3><?php echo htmlspecialchars($plant['name']); ?></h3>
                            <?php if($plant['stock'] <= 5 && $plant['stock'] > 0): ?>
                                <p style="color:var(--danger); font-size:0.8rem; margin-bottom: 0.5rem;"><i class="fas fa-exclamation-triangle"></i> Only <?php echo $plant['stock']; ?> left!</p>
                            <?php elseif($plant['stock'] == 0): ?>
                                <p style="color:var(--danger); font-size:0.8rem; margin-bottom: 0.5rem;"><i class="fas fa-times-circle"></i> Out of Stock</p>
                            <?php else: ?>
                                <p style="color:var(--primary); font-size:0.8rem; margin-bottom: 0.5rem;"><i class="fas fa-check-circle"></i> In Stock</p>
                            <?php endif; ?>
                            
                            <div class="flex-between mt-1">
                                <span class="price">₹<?php echo number_format($plant['price'], 2); ?></span>
                                <a href="plant-details.php?id=<?php echo $plant['id']; ?>" class="btn btn-secondary" style="padding: 0.25rem 0.75rem;">View</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
