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
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($address)) {
        $error = "All fields are required.";
    } elseif ($password !== $cpassword) {
        $error = "Passwords do not match.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, address) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $phone, $hashed, $address])) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 600px; margin: 4rem auto;">
    <div class="card" style="padding: 2rem;">
        <h2 class="text-center text-primary mb-2">Create an Account</h2>
        
        <?php if($error): ?>
            <div style="color: var(--danger); margin-bottom: 1rem; text-align: center; border: 1px solid var(--danger); padding: 0.5rem; border-radius: 8px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        <?php if($success): ?>
            <div style="color: var(--primary); margin-bottom: 1rem; text-align: center; border: 1px solid var(--primary); padding: 0.5rem; border-radius: 8px;">
                <?php echo $success; ?>
            </div>
            <script>setTimeout(() => window.location.href='login.php', 2000);</script>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group mb-1">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
                <div class="form-group mb-1">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
            </div>
            <div class="form-group mb-1">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="form-group mb-1">
                <label>Delivery Address</label>
                <textarea name="address" class="form-control" rows="3" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
            </div>
            <div class="grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group mb-1">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group mb-1">
                    <label>Confirm Password</label>
                    <input type="password" name="cpassword" class="form-control" required>
                </div>
            </div>
            
            <button type="submit" class="btn mt-1" style="width: 100%;">Register</button>
        </form>
        
        <p class="text-center mt-2 text-muted">
            Already have an account? <a href="login.php" class="text-primary font-weight-500">Login here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
