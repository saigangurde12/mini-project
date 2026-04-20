<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();
$user_id = $_SESSION['user_id'];

// Get all orders for this user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

$selected_order = null;
$order_items = [];

if(isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $selected_order = $stmt->fetch();
    
    if($selected_order) {
        $st_items = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN plants p ON oi.plant_id = p.id WHERE oi.order_id = ?");
        $st_items->execute([$order_id]);
        $order_items = $st_items->fetchAll();
    }
}

include 'includes/header.php';
?>

<style>
/* Tracking Timeline CSS */
.timeline {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
    position: relative;
    padding-bottom: 2rem;
}
.timeline::before {
    content: '';
    position: absolute;
    top: 15px;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--border);
    z-index: 1;
}
.step {
    position: relative;
    z-index: 2;
    text-align: center;
    flex: 1;
}
.step .circle {
    width: 34px;
    height: 34px;
    background: var(--border);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: white;
    font-weight: bold;
    transition: all 0.3s ease;
}
.step.active .circle {
    background: var(--primary);
    box-shadow: 0 0 0 5px rgba(34, 197, 94, 0.2);
}
.step .label {
    margin-top: 0.5rem;
    font-size: 0.9rem;
    color: var(--text-muted);
}
.step.active .label {
    color: var(--text-main);
    font-weight: 600;
}
/* Connect active steps with green line segments if possible, but keeping it simple for now */
</style>

<div class="container" style="padding: 3rem 0; min-height: 60vh;">
    <h2 class="mb-2">My Orders & Tracking</h2>
    
    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
        
        <!-- Order History List -->
        <div style="flex: 1; min-width: 300px; max-width: 400px;">
            <div class="card" style="padding: 1.5rem;">
                <h3 class="mb-1 text-primary border-bottom">Order History</h3>
                <?php if(empty($orders)): ?>
                    <p class="text-muted">You have no previous orders.</p>
                <?php else: ?>
                    <ul style="list-style: none; padding: 0;">
                        <?php foreach($orders as $o): ?>
                            <li style="margin-bottom: 1rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem;">
                                <div class="flex-between">
                                    <strong>#<?php echo str_pad($o['id'], 6, '0', STR_PAD_LEFT); ?></strong>
                                    <span style="font-size: 0.9rem; color: var(--text-muted);"><?php echo date('d M Y', strtotime($o['created_at'])); ?></span>
                                </div>
                                <div class="flex-between mt-1">
                                    <span style="color: var(--primary); font-weight: 500;">₹<?php echo number_format($o['total_amount'], 2); ?></span>
                                    <a href="track-order.php?id=<?php echo $o['id']; ?>" class="btn btn-secondary" style="padding: 0.2rem 0.5rem; font-size: 0.8rem;">Track</a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Order Tracking Details -->
        <div style="flex: 2; min-width: 300px;">
            <?php if($selected_order): ?>
                <div class="card" style="padding: 2rem;">
                    <h3 class="mb-1 text-primary">Tracking Order #<?php echo str_pad($selected_order['id'], 6, '0', STR_PAD_LEFT); ?></h3>
                    <p class="text-muted mb-2">Order placed on <?php echo date('F d, Y h:i A', strtotime($selected_order['created_at'])); ?></p>
                    
                    <?php 
                        $status = $selected_order['status'];
                        $is_cancelled = ($status == 'Cancelled');
                    ?>
                    
                    <?php if($is_cancelled): ?>
                        <div style="padding: 1rem; background: rgba(239, 68, 68, 0.1); color: var(--danger); border-radius: 8px; text-align: center; font-weight: bold; margin-bottom: 2rem;">
                            This order was cancelled.
                        </div>
                    <?php else: ?>
                        <!-- Status Timeline -->
                        <div class="timeline">
                            <div class="step <?php echo in_array($status, ['Pending','Packed','Shipped','Delivered']) ? 'active' : ''; ?>">
                                <div class="circle"><i class="fas fa-file-invoice"></i></div>
                                <div class="label">Pending</div>
                            </div>
                            <div class="step <?php echo in_array($status, ['Packed','Shipped','Delivered']) ? 'active' : ''; ?>">
                                <div class="circle"><i class="fas fa-box"></i></div>
                                <div class="label">Packed</div>
                            </div>
                            <div class="step <?php echo in_array($status, ['Shipped','Delivered']) ? 'active' : ''; ?>">
                                <div class="circle"><i class="fas fa-truck"></i></div>
                                <div class="label">Shipped</div>
                            </div>
                            <div class="step <?php echo $status == 'Delivered' ? 'active' : ''; ?>">
                                <div class="circle"><i class="fas fa-home"></i></div>
                                <div class="label">Delivered</div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <h4 class="mt-2 text-primary border-bottom mb-1">Order Items</h4>
                    <table style="width: 100%; border-collapse: collapse;">
                        <?php foreach($order_items as $item): ?>
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 0.5rem 0; display: flex; align-items: center; gap: 1rem;">
                                    <img src="<?php echo getPlantImage($item['image']); ?>" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </td>
                                <td style="text-align: right;">x<?php echo $item['qty']; ?></td>
                                <td style="text-align: right;">₹<?php echo number_format($item['price'] * $item['qty'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                    
                    <div style="text-align: right; margin-top: 1rem; font-size: 1.2rem; font-weight: bold;">
                        Total: <span class="text-primary">₹<?php echo number_format($selected_order['total_amount'], 2); ?></span>
                    </div>

                    <div style="text-align: right; margin-top: 1rem;">
                        <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Download Receipt</button>
                    </div>
                </div>
            <?php else: ?>
                <div class="card text-center" style="padding: 3rem;">
                    <i class="fas fa-box-open text-muted" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3 class="text-muted">Select an order from the list to track.</h3>
                </div>
            <?php endif; ?>
        </div>
        
    </div>
</div>

<?php include 'includes/footer.php'; ?>
