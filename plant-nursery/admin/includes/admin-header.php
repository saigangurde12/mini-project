<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Plant Nursery</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body style="background: var(--background);">

<?php if(isAdminLoggedIn()): ?>
<div class="admin-layout" id="adminLayout">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <h2><i class="fas fa-leaf"></i> EcoPlant</h2>
        <ul class="admin-nav mt-2">
            <li><a href="<?php echo ADMIN_URL; ?>/dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt" style="width:25px;"></i> Dashboard</a></li>
            <li><a href="<?php echo ADMIN_URL; ?>/manage-categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-categories.php' ? 'active' : ''; ?>"><i class="fas fa-tags" style="width:25px;"></i> Categories</a></li>
            <li><a href="<?php echo ADMIN_URL; ?>/manage-plants.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-plants.php' ? 'active' : ''; ?>"><i class="fas fa-seedling" style="width:25px;"></i> Plants</a></li>
            <li><a href="<?php echo ADMIN_URL; ?>/manage-orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-orders.php' ? 'active' : ''; ?>"><i class="fas fa-shopping-cart" style="width:25px;"></i> Orders</a></li>
            <li><a href="<?php echo ADMIN_URL; ?>/manage-users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-users.php' ? 'active' : ''; ?>"><i class="fas fa-users" style="width:25px;"></i> Customers</a></li>
            <li><a href="<?php echo ADMIN_URL; ?>/reports.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>"><i class="fas fa-chart-bar" style="width:25px;"></i> Reports</a></li>
            <li><a href="<?php echo ADMIN_URL; ?>/logout.php"><i class="fas fa-sign-out-alt" style="width:25px;"></i> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <header class="flex-between mb-2">
            <div>
                <button class="menu-btn" onclick="document.getElementById('adminSidebar').style.display = document.getElementById('adminSidebar').style.display === 'none' ? 'block' : 'none';"><i class="fas fa-bars"></i></button>
            </div>
            <div>
                <span class="text-primary font-weight-500">Welcome, <?php echo isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin'; ?></span>
            </div>
        </header>
<?php endif; ?>
