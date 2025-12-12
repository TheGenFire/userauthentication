<?php
require '../includes/auth_check.php';
require '../includes/rbac_check.php';
require '../includes/db_connect.php';
require '../includes/functions.php';

$id = $_GET['id'] ?? null;
if(!$id) exit('User ID missing');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newPassword = hashPassword($_POST['password']);
    $stmt = $pdo->prepare("UPDATE users SET password=? WHERE user_id=?");
    $stmt->execute([$newPassword, $id]);
    header('Location: index.php');
    exit();
}
?>

<form method="POST">
    New Password: <input type="password" name="password" required><br>
    <button type="submit">Change Password</button>
</form>
