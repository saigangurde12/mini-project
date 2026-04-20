<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdminLogin();

// Fetch counts
$c_plants = $pdo->query("SELECT count(*) FROM plants")->fetchColumn();
$c_orders = $pdo->query("SELECT count(*) FROM orders")->fetchColumn();
$c_users = $pdo->query("SELECT count(*) FROM users")->fetchColumn();
$c_revenue = $pdo->query("SELECT sum(total_amount) FROM orders WHERE status = 'Delivered'")->fetchColumn();

// Low stock plants
$low_stock = $pdo->query("SELECT name, stock FROM plants WHERE stock <= 5 ORDER BY stock ASC")->fetchAll();

include 'includes/admin-header.php';
?>

<h1 class="mb-2">Admin Dashboard</h1>

<div class="grid-4 mb-2">
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary);">
        <h3 class="text-muted" style="font-size: 1rem;"><i class="fas fa-seedling"></i> Total Plants</h3>
        <p style="font-size: 2rem; font-weight: bold;" class="mt-1"><?php echo $c_plants; ?></p>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid #3B82F6;">
        <h3 class="text-muted" style="font-size: 1rem;"><i class="fas fa-shopping-cart"></i> Total Orders</h3>
        <p style="font-size: 2rem; font-weight: bold;" class="mt-1"><?php echo $c_orders; ?></p>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid #8B5CF6;">
        <h3 class="text-muted" style="font-size: 1rem;"><i class="fas fa-users"></i> Total Customers</h3>
        <p style="font-size: 2rem; font-weight: bold;" class="mt-1"><?php echo $c_users; ?></p>
    </div>
    <div class="card" style="padding: 1.5rem; border-left: 4px solid #F59E0B;">
        <h3 class="text-muted" style="font-size: 1rem;"><i class="fas fa-rupee-sign"></i> Revenue (Delivered)</h3>
        <p style="font-size: 2rem; font-weight: bold;" class="mt-1">₹<?php echo number_format($c_revenue?:0, 2); ?></p>
    </div>
</div>

<div class="grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <!-- Recent Orders -->
    <div class="card" style="padding: 1.5rem;">
        <h3 class="mb-1 border-bottom border-primary text-primary">Recent Orders</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recents = $pdo->query("SELECT id, total_amount, status FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();
                    foreach($recents as $ro):
                    ?>
                    <tr>
                        <td>#<?php echo str_pad($ro['id'], 6, '0', STR_PAD_LEFT); ?></td>
                        <td>₹<?php echo number_format($ro['total_amount'], 2); ?></td>
                        <td><span class="btn btn-secondary" style="padding: 0.2rem 0.5rem; font-size: 0.8rem; border:none; background: var(--border);"><?php echo $ro['status']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(!$recents) echo "<tr><td colspan='3'>No recent orders</td></tr>"; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-1"><a href="manage-orders.php" class="text-primary font-weight-500">View All Orders</a></div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="card" style="padding: 1.5rem;">
        <h3 class="mb-1 border-bottom text-danger" style="color: var(--danger);"><i class="fas fa-exclamation-triangle"></i> Low Stock Alerts</h3>
        <ul style="list-style: none;">
            <?php foreach($low_stock as $ls): ?>
            <li class="flex-between mb-1 py-1" style="border-bottom: 1px dotted var(--border);">
                <span><?php echo htmlspecialchars($ls['name']); ?></span>
                <span style="color: var(--danger); font-weight: bold; padding: 0.2rem 0.5rem; background: rgba(239,68,68,0.1); border-radius: 4px;">
                    <?php echo $ls['stock']; ?> left!
                </span>
            </li>
            <?php endforeach; ?>
            <?php if(!$low_stock) echo "<p class='mt-1 text-muted'>All plants are sufficiently stocked.</p>"; ?>
        </ul>
        <div class="mt-1"><a href="manage-plants.php" class="text-primary font-weight-500">Manage Plants</a></div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
