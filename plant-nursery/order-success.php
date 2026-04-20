<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Verify order belongs to user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if(!$order) {
    header("Location: index.php");
    exit();
}

include 'includes/header.php';
?>

<div class="container" style="padding: 5rem 0; min-height: 60vh;">
    <div class="card text-center" style="max-width: 600px; margin: 0 auto; padding: 3rem;">
        <i class="fas fa-check-circle" style="color: var(--primary); font-size: 5rem; margin-bottom: 1.5rem;"></i>
        <h1 class="text-primary mb-1">Order Placed Successfully!</h1>
        <p class="text-muted mb-2">Thank you for your purchase. Your order has been placed and is currently being processed.</p>
        
        <div style="background: rgba(34, 197, 94, 0.1); border-radius: 8px; padding: 1.5rem; display: inline-block; text-align: left; margin-bottom: 2rem;">
            <p><strong>Order ID:</strong> #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></p>
            <p><strong>Total Amount:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></p>
            <p><strong>Payment Mode:</strong> <?php echo htmlspecialchars($order['payment_mode']); ?></p>
            <p><strong>Status:</strong> <span class="text-primary font-weight-500"><?php echo $order['status']; ?></span></p>
        </div>
        
        <div>
            <a href="track-order.php?id=<?php echo $order['id']; ?>" class="btn mr-1 mt-1">Track Order</a>
            <a href="plants.php" class="btn btn-secondary mt-1">Continue Shopping</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
