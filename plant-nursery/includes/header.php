<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plant Nursery Management System</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <header>
        <div class="container navbar">
            <a href="<?php echo BASE_URL; ?>/index.php" class="logo">
                <i class="fas fa-leaf"></i> EcoPlant
            </a>
            
            <button class="menu-btn" id="menuBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <nav class="nav-links" id="navLinks">
                <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
                <a href="<?php echo BASE_URL; ?>/plants.php">Shop Plants</a>
                
                <?php if(isLoggedIn()): ?>
                    <a href="<?php echo BASE_URL; ?>/track-order.php">Track Order</a>
                    <a href="<?php echo BASE_URL; ?>/logout.php">Logout</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/login.php">Login</a>
                    <a href="<?php echo BASE_URL; ?>/register.php">Register</a>
                <?php endif; ?>
                
                <a href="<?php echo BASE_URL; ?>/cart.php" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge" id="cartBadge"><?php echo getCartCount($pdo); ?></span>
                </a>

                <button id="themeToggle" style="background:none;border:none;cursor:pointer;color:var(--text-main);font-size:1.2rem;">
                    <i class="fas fa-moon"></i>
                </button>
            </nav>
        </div>
    </header>
    
    <div class="toast-container" id="toastContainer"></div>
    <!-- Main content starts here -->
    <main>
