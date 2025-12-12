<?php
require 'includes/auth_check.php';
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
<h2>Welcome, <?= $_SESSION['username']; ?>!</h2>
<a href="users/index.php">User Management (Admin Only)</a><br>
<a href="inventory/index.php">Inventory</a><br>
<a href="inventory/pos/index.php">POS</a><br>
<a href="logout.php">Logout</a>
</body>
</html>
