<?php
require '../includes/auth_check.php';
require '../includes/rbac_check.php';
require '../includes/db_connect.php';

$stmt = $pdo->query("SELECT * FROM users WHERE is_active = 1");
$users = $stmt->fetchAll();
?>
<h2>User List</h2>
<a href="add.php">Add New User</a>
<table border="1">
<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr>
<?php foreach($users as $user): ?>
<tr>
    <td><?= $user['user_id']; ?></td>
    <td><?= $user['username']; ?></td>
    <td><?= $user['email']; ?></td>
    <td><?= $user['user_role']; ?></td>
    <td>
        <a href="edit.php?id=<?= $user['user_id']; ?>">Edit</a> |
        <a href="change_password.php?id=<?= $user['user_id']; ?>">Change Password</a> |
        <a href="delete.php?id=<?= $user['user_id']; ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
