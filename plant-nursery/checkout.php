<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Fetch Cart Items
$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.qty, p.id as plant_id, p.price, p.stock
    FROM cart c 
    JOIN plants p ON c.plant_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if(empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

$total_price = 0;
foreach($cart_items as $item) {
    // Only checkout if stock is available
    if($item['qty'] > 0 && $item['stock'] >= $item['qty']){
        $total_price += $item['price'] * $item['qty'];
    }
}
$shipping = $total_price >= 999 ? 0 : 50;
$final_total = $total_price + $shipping;

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $name = sanitizeInput($_POST['name']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    $payment_mode = sanitizeInput($_POST['payment_mode']);
    
    if(empty($name) || empty($phone) || empty($address) || empty($payment_mode)){
        $error = "Please fill all details.";
    } else {
        try {
            $pdo->beginTransaction();
            
            // Insert Order
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, payment_mode) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $final_total, $payment_mode]);
            $order_id = $pdo->lastInsertId();
            
            // Insert Order Items and Update Stock
            foreach($cart_items as $item) {
                // Insert item
                $ins = $pdo->prepare("INSERT INTO order_items (order_id, plant_id, qty, price) VALUES (?, ?, ?, ?)");
                $ins->execute([$order_id, $item['plant_id'], $item['qty'], $item['price']]);
                
                // Reduce Stock
                $upd = $pdo->prepare("UPDATE plants SET stock = stock - ? WHERE id = ?");
                $upd->execute([$item['qty'], $item['plant_id']]);
            }
            
            // Clear Cart
            $clr = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $clr->execute([$user_id]);
            
            $pdo->commit();
            header("Location: order-success.php?id=" . $order_id);
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Failed to place order. " . $e->getMessage();
        }
    }
}

// Fetch user defaults
$user_stmt = $pdo->prepare("SELECT name, phone, address FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch();

include 'includes/header.php';
?>

<div class="container" style="padding: 3rem 0;">
    <h2 class="mb-2 text-center">Secure Checkout</h2>

    <?php if($error): ?>
        <div style="color: var(--danger); margin-bottom: 1rem; text-align: center; border: 1px solid var(--danger); padding: 0.5rem; border-radius: 8px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
        <!-- Checkout Form -->
        <div style="flex: 2; min-width: 300px;">
            <div class="card" style="padding: 2rem;">
                <h3 class="mb-2 text-primary border-bottom">Shipping Details</h3>
                <form action="" method="POST" id="checkoutForm">
                    <div class="form-group mb-1">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($user['name']); ?>">
                    </div>
                    <div class="form-group mb-1">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control" required value="<?php echo htmlspecialchars($user['phone']); ?>">
                    </div>
                    <div class="form-group mb-2">
                        <label>Complete Delivery Address</label>
                        <textarea name="address" class="form-control" rows="4" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>

                    <h3 class="mb-1 text-primary">Payment Method</h3>
                    <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                        <label style="flex: 1; border: 1px solid var(--border); padding: 1rem; border-radius: 8px; cursor: pointer; text-align: center;">
                            <input type="radio" name="payment_mode" value="Cash on Delivery" checked>
                            <div class="mt-1"><i class="fas fa-money-bill-wave text-primary" style="font-size: 2rem;"></i></div>
                            <div class="mt-1 font-weight-500">Cash on Delivery</div>
                        </label>
                        <label style="flex: 1; border: 1px solid var(--border); padding: 1rem; border-radius: 8px; cursor: pointer; text-align: center;">
                            <input type="radio" name="payment_mode" value="Online Payment">
                            <div class="mt-1"><i class="fas fa-credit-card text-primary" style="font-size: 2rem;"></i></div>
                            <div class="mt-1 font-weight-500">Online Payment</div>
                            <div style="font-size: 0.7rem; color: var(--text-muted);">(Mock/Test)</div>
                        </label>
                    </div>

                    <input type="hidden" name="place_order" value="1">
                    <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem; padding: 1rem;">Confirm Order - ₹<?php echo number_format($final_total, 2); ?></button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div style="flex: 1; min-width: 250px;">
            <div class="card" style="padding: 1.5rem; position: sticky; top: 100px;">
                <h3 class="mb-1 text-primary">Order Summary</h3>
                <p class="text-muted mb-2">You have <?php echo count($cart_items); ?> items in your cart.</p>
                
                <div class="flex-between mb-1" style="border-bottom: 1px dashed var(--border); padding-bottom: 0.5rem;">
                    <span class="text-muted">Subtotal</span>
                    <span style="font-weight: 500;">₹<?php echo number_format($total_price, 2); ?></span>
                </div>
                
                <div class="flex-between mb-1" style="border-bottom: 1px dashed var(--border); padding-bottom: 0.5rem;">
                    <span class="text-muted">Delivery</span>
                    <span style="font-weight: 500;"><?php echo $shipping == 0 ? '<span style="color:var(--primary);">FREE</span>' : '₹50.00'; ?></span>
                </div>
                
                <div class="flex-between mt-1">
                    <span style="font-weight: bold; font-size: 1.2rem;">Total</span>
                    <span class="price text-primary" style="font-weight: bold; font-size: 1.2rem;">₹<?php echo number_format($final_total, 2); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
