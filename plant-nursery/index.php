<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Fetch Featured Plants
$featured_stmt = $pdo->query("SELECT * FROM plants LIMIT 4");
$featured_plants = $featured_stmt->fetchAll();

// Fetch Categories
$cat_stmt = $pdo->query("SELECT * FROM categories LIMIT 4");
$categories = $cat_stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Bring Nature Into Your Home</h1>
        <p>Discover a wide variety of indoor and outdoor plants perfectly suited for your space.</p>
        <a href="plants.php" class="btn">Shop Now <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<!-- Benefits Section -->
<section style="padding: 4rem 0; background: var(--white);">
    <div class="container">
        <div class="grid-4 text-center">
            <div>
                <i class="fas fa-shipping-fast text-primary" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3>Free Shipping</h3>
                <p class="text-muted text-sm mt-1">On orders over ₹999</p>
            </div>
            <div>
                <i class="fas fa-leaf text-primary" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3>Fresh Plants</h3>
                <p class="text-muted text-sm mt-1">Directly from the nursery</p>
            </div>
            <div>
                <i class="fas fa-headset text-primary" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3>24/7 Support</h3>
                <p class="text-muted text-sm mt-1">Get plant care assistance</p>
            </div>
            <div>
                <i class="fas fa-undo text-primary" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3>7-Day Return</h3>
                <p class="text-muted text-sm mt-1">If the plant arrives damaged</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Plants -->
<section style="padding: 4rem 0;">
    <div class="container">
        <div class="flex-between mb-2">
            <h2>Featured Plants</h2>
            <a href="plants.php" class="text-primary font-weight-500">View All</a>
        </div>
        <div class="grid-4">
            <?php foreach($featured_plants as $plant): ?>
            <div class="card plant-card">
                <img src="<?php echo getPlantImage($plant['image']); ?>" alt="<?php echo htmlspecialchars($plant['name']); ?>" class="card-img">
                <div class="card-body">
                    <h3><?php echo htmlspecialchars($plant['name']); ?></h3>
                    <div class="flex-between mt-1">
                        <span class="price">₹<?php echo number_format($plant['price'], 2); ?></span>
                        <a href="plant-details.php?id=<?php echo $plant['id']; ?>" class="btn" style="padding: 0.25rem 0.75rem;"><i class="fas fa-cart-plus"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($featured_plants)): ?>
                <p>No featured plants currently available.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section style="padding: 4rem 0; background: var(--white);">
    <div class="container">
        <h2 class="text-center mb-2">Shop by Category</h2>
        <div class="grid-4">
            <?php foreach($categories as $cat): ?>
            <a href="plants.php?category=<?php echo $cat['id']; ?>" class="card text-center" style="padding: 2rem;">
                <i class="fas fa-seedling text-primary" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3><?php echo htmlspecialchars($cat['category_name']); ?></h3>
            </a>
            <?php endforeach; ?>
            <?php if(empty($categories)): ?>
                <p class="text-center">No categories found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
