<?php
require_once 'config.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Remove from cart
if (isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $user_id]);
    $_SESSION['flash_msg'] = "Item removed from cart.";
    header("Location: cart.php");
    exit();
}

// Update Qty
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_qty'])) {
    foreach ($_POST['qtys'] as $cart_id => $qty) {
        $qty = (int)$qty;
        if($qty < 1) $qty = 1;
        
        // Ensure not exceeding stock
        $stmt_st = $pdo->prepare("SELECT p.stock FROM cart c JOIN plants p ON c.plant_id = p.id WHERE c.id = ?");
        $stmt_st->execute([$cart_id]);
        $st = $stmt_st->fetch();
        if($st && $qty > $st['stock']){
            $qty = $st['stock'];
        }

        $stmt = $pdo->prepare("UPDATE cart SET qty = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$qty, $cart_id, $user_id]);
    }
    $_SESSION['flash_msg'] = "Cart updated successfully.";
    header("Location: cart.php");
    exit();
}

// Fetch Cart Items
$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.qty, p.id as plant_id, p.name, p.price, p.image, p.stock
    FROM cart c 
    JOIN plants p ON c.plant_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$total_price = 0;

include 'includes/header.php';
?>

<?php 
if(isset($_SESSION['flash_msg'])) {
    echo "<div data-flash-msg='" . htmlspecialchars($_SESSION['flash_msg']) . "'></div>";
    unset($_SESSION['flash_msg']);
}
?>

<div class="container" style="padding: 3rem 0; min-height: 50vh;">
    <h2 class="mb-2">Your Shopping Cart</h2>
    
    <?php if(empty($cart_items)): ?>
        <div class="card text-center" style="padding: 3rem;">
            <i class="fas fa-shopping-cart text-muted" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h3 class="text-muted">Your cart is empty.</h3>
            <a href="plants.php" class="btn mt-2">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
            
            <!-- Cart Items -->
            <div style="flex: 2; min-width: 300px;">
                <div class="card" style="padding: 1.5rem;">
                    <form action="cart.php" method="POST">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($cart_items as $item): 
                                        $subtotal = $item['price'] * $item['qty'];
                                        $total_price += $subtotal;
                                    ?>
                                    <tr>
                                        <td style="display: flex; align-items: center; gap: 1rem;">
                                            <img src="<?php echo getPlantImage($item['image']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                            <a href="plant-details.php?id=<?php echo $item['plant_id']; ?>" style="font-weight: 500; color: var(--text-main);"><?php echo htmlspecialchars($item['name']); ?></a>
                                        </td>
                                        <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                        <td>
                                            <input type="number" name="qtys[<?php echo $item['cart_id']; ?>]" value="<?php echo $item['qty']; ?>" min="1" max="<?php echo $item['stock']; ?>" class="form-control" style="width: 80px; padding: 0.5rem;">
                                        </td>
                                        <td>₹<?php echo number_format($subtotal, 2); ?></td>
                                        <td>
                                            <a href="cart.php?remove=<?php echo $item['cart_id']; ?>" class="btn btn-danger" style="padding: 0.5rem; border-radius: 4px;"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="flex-between mt-2">
                            <button type="submit" name="update_qty" class="btn btn-secondary"><i class="fas fa-sync"></i> Update Cart</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div style="flex: 1; min-width: 250px;">
                <div class="card" style="padding: 1.5rem; position: sticky; top: 100px;">
                    <h3 class="mb-1 text-primary">Order Summary</h3>
                    
                    <div class="flex-between mb-1" style="border-bottom: 1px dashed var(--border); padding-bottom: 0.5rem;">
                        <span class="text-muted">Subtotal</span>
                        <span style="font-weight: 500;">₹<?php echo number_format($total_price, 2); ?></span>
                    </div>
                    
                    <div class="flex-between mb-1" style="border-bottom: 1px dashed var(--border); padding-bottom: 0.5rem;">
                        <span class="text-muted">Delivery</span>
                        <?php if($total_price >= 999): ?>
                            <span style="color: var(--primary); font-weight: 500;">FREE</span>
                        <?php else: ?>
                            <span style="font-weight: 500;">₹50.00</span>
                            <?php $total_price += 50; ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex-between mt-1 mb-2">
                        <span style="font-weight: bold; font-size: 1.2rem;">Total</span>
                        <span class="price text-primary" style="font-weight: bold; font-size: 1.2rem;">₹<?php echo number_format($total_price, 2); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="btn" style="display: block; text-align: center; width: 100%;">Proceed to Checkout</a>
                </div>
            </div>
            
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
