<?php
require '../includes/auth_check.php';
require '../includes/rbac_check.php';
require '../includes/db_connect.php';

$id = $_GET['id'] ?? null;
if(!$id) exit('User ID missing');

$stmt = $pdo->prepare("UPDATE users SET is_active=0 WHERE user_id=?");
$stmt->execute([$id]);

header('Location: index.php');
exit();
?>
