<?php
require '../includes/auth_check.php';
require '../includes/rbac_check.php';
require '../includes/db_connect.php';
require '../includes/functions.php';

$id = $_GET['id'] ?? null;
if(!$id) exit('User ID missing');

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $role = $_POST['user_role'];

    $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, user_role=? WHERE user_id=?");
    $stmt->execute([$username, $email, $role, $id]);

    header('Location: index.php');
    exit();
}
?>

<form method="POST">
    Username: <input type="text" name="username" value="<?= $user['username']; ?>" required><br>
    Email: <input type="email" name="email" value="<?= $user['email']; ?>" required><br>
    Role:
    <select name="user_role">
        <option value="Admin" <?= $user['user_role']=='Admin'?'selected':''; ?>>Admin</option>
        <option value="Manager" <?= $user['user_role']=='Manager'?'selected':''; ?>>Manager</option>
        <option value="Staff" <?= $user['user_role']=='Staff'?'selected':''; ?>>Staff</option>
    </select><br>
    <button type="submit">Update User</button>
</form>
