<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdminLogin();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = sanitizeInput($_POST['status']);
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if($stmt->execute([$status, $order_id])) {
        $msg = "<div class='toast show' style='position:relative; background: #10B981;'>Order Status Updated!</div>";
    }
}

$orders = $pdo->query("
    SELECT o.*, u.name, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="flex-between mb-2 border-bottom pb-1">
    <h1>Manage Orders</h1>
</div>

<?php if($msg) echo $msg . '<br>'; ?>

<div class="card" style="padding: 1.5rem;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $o): ?>
                <tr>
                    <td><strong>#<?php echo str_pad($o['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                    <td>
                        <?php echo htmlspecialchars($o['name']); ?><br>
                        <span style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($o['email']); ?></span>
                    </td>
                    <td><?php echo date('d M Y, h:i A', strtotime($o['created_at'])); ?></td>
                    <td>₹<?php echo number_format($o['total_amount'], 2); ?></td>
                    <td><?php echo htmlspecialchars($o['payment_mode']); ?></td>
                    <td>
                        <span style="padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.8rem; font-weight: bold; background: var(--border); color: var(--text-main);">
                            <?php echo $o['status']; ?>
                        </span>
                    </td>
                    <td>
                        <form action="" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                            <select name="status" class="form-control" style="padding: 0.3rem; width: 120px;" <?php if($o['status'] == 'Delivered' || $o['status'] == 'Cancelled') echo 'disabled'; ?>>
                                <option value="Pending" <?php echo $o['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Packed" <?php echo $o['status'] == 'Packed' ? 'selected' : ''; ?>>Packed</option>
                                <option value="Shipped" <?php echo $o['status'] == 'Shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="Delivered" <?php echo $o['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="Cancelled" <?php echo $o['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <?php if($o['status'] != 'Delivered' && $o['status'] != 'Cancelled'): ?>
                                <button type="submit" name="update_status" class="btn" style="padding: 0.2rem 0.5rem;"><i class="fas fa-check"></i></button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($orders)) echo "<tr><td colspan='7' class='text-center'>No orders found.</td></tr>"; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
