<?php
require '../includes/auth_check.php';
require '../includes/rbac_check.php';
require '../includes/db_connect.php';
require '../includes/functions.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = hashPassword($_POST['password']);
    $role = $_POST['user_role'];

    $stmt = $pdo->prepare("INSERT INTO users (username,email,password,user_role) VALUES (?,?,?,?)");
    $stmt->execute([$username,$email,$password,$role]);

    header('Location: index.php');
    exit();
}
?>

<form method="POST">
    Username: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    Role: 
    <select name="user_role">
        <option value="Admin">Admin</option>
        <option value="Manager">Manager</option>
        <option value="Staff">Staff</option>
    </select><br>
    <button type="submit">Add User</button>
</form>
