<?php
require_once 'config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 500px; margin: 4rem auto;">
    <div class="card" style="padding: 2rem;">
        <h2 class="text-center text-primary mb-2">Login to EcoPlant</h2>
        
        <?php if($error): ?>
            <div style="color: var(--danger); margin-bottom: 1rem; text-align: center; border: 1px solid var(--danger); padding: 0.5rem; border-radius: 8px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="width: 100%;">Login</button>
        </form>
        
        <p class="text-center mt-2 text-muted">
            Don't have an account? <a href="register.php" class="text-primary font-weight-500">Register here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
