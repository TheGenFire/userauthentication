<?php
session_start();

if (!isset($_SESSION['receipt'])) {
    die("No receipt available.");
}

$receipt = $_SESSION['receipt'];
?>

<h2>RECEIPT</h2>
<hr>

<table border="1" cellpadding="8">
<tr>
    <th>Product</th>
    <th>Qty</th>
    <th>Total</th>
</tr>

<?php foreach ($receipt['items'] as $item): ?>
<tr>
    <td><?= htmlspecialchars($item['name']) ?></td>
    <td><?= $item['quantity'] ?></td>
    <td>₱<?= $item['price'] * $item['quantity'] ?></td>
</tr>
<?php endforeach; ?>

</table>

<hr>
<b>Grand Total:</b> ₱<?= number_format($receipt['total'], 2) ?><br>
<b>Payment:</b> ₱<?= number_format($receipt['payment'], 2) ?><br>
<b>Change:</b> ₱<?= number_format($receipt['change'], 2) ?><br>

<br><br>
<a href="pos.php">New Transaction</a>
