<?php
// index.php — Landing page / redirect
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: user/menu.php');
} else {
    header('Location: auth/login.php');
}
exit;
