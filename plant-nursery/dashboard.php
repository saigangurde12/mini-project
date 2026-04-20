<?php
require_once 'config.php';
// This is a catch-all to redirect root-level dashboard requests to the correct admin folder
header("Location: " . ADMIN_URL . "/dashboard.php");
exit();
?>
