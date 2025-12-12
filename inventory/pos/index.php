<?php
session_start();
require_once "../db.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<h2>Point of Sale (POS)</h2>

<form action="add_to_cart.php" method="post">
    <label>Product ID:</label><br>
    <input type="text" name="product_id" required><br><br>

    <label>Quantity:</label><br>
    <input type="number" name="quantity" min="1" required><br><br>

    <button type="submit">Add to Cart</button>
</form>

<hr>

<h3>Cart</h3>
<table border="1" cellpadding="8">
<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Subtotal</th>
    <th>Action</th>
</tr>

<?php foreach ($_SESSION['cart'] as $pid => $item): ?>
<tr>
    <td><?= htmlspecialchars($item['name']) ?></td>
    <td><?= $item['price'] ?></td>
    <td><?= $item['quantity'] ?></td>
    <td><?= $item['price'] * $item['quantity'] ?></td>
    <td><a href="remove_from_cart.php?id=<?= $pid ?>">Remove</a></td>
</tr>
<?php endforeach; ?>
</table>

<h3>Grand Total: ₱<?= number_format($total, 2) ?></h3>

<form action="checkout.php" method="post">
    <label>Payment Amount:</label><br>
    <input type="number" name="payment" min="0" step="0.01" required><br><br>

    <button type="submit">Checkout</button>
</form>
