<?php
// Task 1: show all customers with salary > 20,000
require_once 'auth.php';
require_once 'config.php';
include 'includes/header.php';

$sql = "SELECT customer_id, name, city, salary FROM customers WHERE salary > 20000 ORDER BY salary DESC";
$result = $conn->query($sql);
?>
<div class="content">
<h2>Customers With Salary More Than 20,000</h2>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th><th>City</th><th>Salary</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['customer_id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['city']); ?></td>
<td><?php echo $row['salary']; ?></td>
</tr>
<?php } ?>
</table>
</div>
<?php include 'includes/footer.php'; ?>
