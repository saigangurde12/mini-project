<?php
require_once '../config.php';
require_once '../includes/functions.php';

if (isAdminLoggedIn()) {
    header("Location: " . ADMIN_URL . "/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please fill all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            header("Location: " . ADMIN_URL . "/dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    }
}

include 'includes/admin-header.php';
?>

<div class="container" style="max-width: 400px; margin: 5rem auto;">
    <div class="card" style="padding: 2rem;">
        <div class="text-center mb-2">
            <i class="fas fa-leaf text-primary" style="font-size: 3rem;"></i>
            <h2 class="mt-1">Admin Control Panel</h2>
        </div>
        
        <?php if($error): ?>
            <div style="color: var(--danger); margin-bottom: 1rem; text-align: center; border: 1px solid var(--danger); padding: 0.5rem; border-radius: 8px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="width: 100%;">Login as Admin</button>
        </form>
        <p class="text-center mt-1 text-muted" style="font-size:0.8rem">Default => admin : password</p>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
