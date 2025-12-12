<?php
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'Admin') {
    header('Location: ../dashboard.php');
    exit();
}
?>
