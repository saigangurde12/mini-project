<?php
require_once 'config.php';
require_once 'includes/functions.php';

if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: plants.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, c.category_name FROM plants p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$plant = $stmt->fetch();

if(!$plant) {
    header("Location: plants.php");
    exit();
}

// Handle Add to Cart
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if(!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
    
    $qty = (int)$_POST['qty'];
    if($qty < 1) $qty = 1;
    if($qty > $plant['stock']) $qty = $plant['stock'];
    
    $user_id = $_SESSION['user_id'];
    
    // check if already in cart
    $chk = $pdo->prepare("SELECT id, qty FROM cart WHERE user_id = ? AND plant_id = ?");
    $chk->execute([$user_id, $plant['id']]);
    $existing = $chk->fetch();
    
    if($existing) {
        $new_qty = $existing['qty'] + $qty;
        if($new_qty > $plant['stock']) $new_qty = $plant['stock'];
        $upd = $pdo->prepare("UPDATE cart SET qty = ? WHERE id = ?");
        $upd->execute([$new_qty, $existing['id']]);
    } else {
        $ins = $pdo->prepare("INSERT INTO cart (user_id, plant_id, qty) VALUES (?, ?, ?)");
        $ins->execute([$user_id, $plant['id'], $qty]);
    }
    // Set success state for Toast UI via session (Flash message pattern)
    $_SESSION['flash_msg'] = "Added to cart successfully!";
    header("Location: plant-details.php?id=" . $id);
    exit();
}

include 'includes/header.php';
?>

<!-- Check for flash message from Add To Cart -->
<?php 
if(isset($_SESSION['flash_msg'])) {
    echo "<div data-flash-msg='" . htmlspecialchars($_SESSION['flash_msg']) . "'></div>";
    unset($_SESSION['flash_msg']);
}
?>

<div class="container" style="padding: 3rem 0;">
    <div style="display: flex; gap: 3rem; flex-wrap: wrap; background: var(--white); padding: 2rem; border-radius: 12px; box-shadow: var(--card-shadow);">
        <!-- Image Section -->
        <div style="flex: 1; min-width: 300px;">
            <img src="<?php echo getPlantImage($plant['image']); ?>" alt="<?php echo htmlspecialchars($plant['name']); ?>" style="width: 100%; border-radius: 12px; object-fit: cover;">
        </div>
        
        <!-- Details Section -->
        <div style="flex: 1; min-width: 300px;">
            <h1 class="text-primary"><?php echo htmlspecialchars($plant['name']); ?></h1>
            <p style="color: var(--text-muted); text-transform: uppercase; font-size: 0.9rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($plant['category_name']); ?></p>
            
            <h2 class="price" style="font-size: 2rem; margin-bottom: 1.5rem; color: var(--text-main);">₹<?php echo number_format($plant['price'], 2); ?></h2>
            
            <p class="mb-2" style="line-height: 1.6; color: var(--text-muted);">
                <?php echo nl2br(htmlspecialchars($plant['description'])); ?>
            </p>
            
            <!-- Plant Care Guide -->
            <div style="background: rgba(34, 197, 94, 0.1); padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                <h3 class="mb-1"><i class="fas fa-info-circle text-primary"></i> Plant Care Guide</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 0.5rem;"><strong><i class="fas fa-tint text-primary" style="width:20px;"></i> Watering:</strong> <?php echo htmlspecialchars($plant['watering'] ?: 'N/A'); ?></li>
                    <li style="margin-bottom: 0.5rem;"><strong><i class="fas fa-sun text-primary" style="width:20px;"></i> Sunlight:</strong> <?php echo htmlspecialchars($plant['sunlight'] ?: 'N/A'); ?></li>
                    <li><strong><i class="fas fa-box text-primary" style="width:20px;"></i> Pot Size:</strong> <?php echo htmlspecialchars($plant['pot_size'] ?: 'N/A'); ?></li>
                </ul>
            </div>
            
            <!-- Add to Cart Form -->
            <?php if($plant['stock'] > 0): ?>
            <form action="" method="POST" style="display: flex; gap: 1rem; align-items: flex-end;">
                <div>
                    <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Quantity (Max <?php echo $plant['stock']; ?>)</label>
                    <input type="number" name="qty" value="1" min="1" max="<?php echo $plant['stock']; ?>" class="form-control" style="width: 100px;">
                </div>
                <button type="submit" name="add_to_cart" class="btn" style="height: 48px; padding: 0 2rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            </form>
            <?php else: ?>
                <div style="padding: 1rem; background: var(--danger); color: white; border-radius: 8px; text-align: center; font-weight: bold;">
                    Out of Stock currently.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
