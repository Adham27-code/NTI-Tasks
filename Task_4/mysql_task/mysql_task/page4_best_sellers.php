<?php
// Task 4: best selling products - quantity sold and profit earned
require_once 'auth.php';
require_once 'config.php';
include 'includes/header.php';

$sql = "SELECT p.name,
        SUM(od.quantity) AS total_qty,
        SUM(od.quantity * (od.price - p.cost_price)) AS profit
        FROM order_details od
        JOIN products p ON od.product_id = p.product_id
        GROUP BY p.product_id, p.name
        ORDER BY total_qty DESC";
$result = $conn->query($sql);
?>
<div class="content">
<h2>Best Selling Products</h2>
<table border="1" cellpadding="8">
<tr><th>Product</th><th>Quantity Sold</th><th>Profit</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo $row['total_qty']; ?></td>
<td><?php echo $row['profit']; ?></td>
</tr>
<?php } ?>
</table>
</div>
<?php include 'includes/footer.php'; ?>
