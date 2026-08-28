<?php
// Task 3: number of orders per customer
require_once 'auth.php';
require_once 'config.php';
include 'includes/header.php';

$sql = "SELECT c.name, COUNT(o.order_id) AS orders_count
        FROM customers c
        LEFT JOIN orders o ON c.customer_id = o.customer_id
        GROUP BY c.customer_id, c.name
        ORDER BY orders_count DESC";
$result = $conn->query($sql);
?>
<div class="content">
<h2>Number of Orders per Customer</h2>
<table border="1" cellpadding="8">
<tr><th>Customer</th><th>Orders</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr><td><?php echo htmlspecialchars($row['name']); ?></td><td><?php echo $row['orders_count']; ?></td></tr>
<?php } ?>
</table>
</div>
<?php include 'includes/footer.php'; ?>
