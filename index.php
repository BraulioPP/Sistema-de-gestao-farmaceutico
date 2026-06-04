<?php
// Redirect to login if not authenticated, otherwise to dashboard
session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit();
?>

