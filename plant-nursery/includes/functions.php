<?php
function sanitizeInput($data) {
    if(is_array($data)) return $data; // simple check
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "/login.php");
        exit();
    }
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: " . BASE_URL . "/admin/index.php");
        exit();
    }
}

function getCartCount($pdo) {
    if(!isLoggedIn()) return 0;
    $stmt = $pdo->prepare("SELECT SUM(qty) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $res = $stmt->fetch();
    return $res['total'] ? $res['total'] : 0;
}

function getPlantImage($image) {
    if (!$image) return 'https://via.placeholder.com/600x600?text=Plant';
    if (strpos($image, 'http') === 0) return $image;
    return BASE_URL . '/uploads/' . $image;
}
?>
