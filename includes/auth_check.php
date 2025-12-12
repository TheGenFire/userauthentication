<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Optional: check if user is active
if(isset($_SESSION['is_active']) && $_SESSION['is_active'] != 1) {
    session_destroy();
    header('Location: ../login.php');
    exit();
}
?>
