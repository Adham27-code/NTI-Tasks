<?php
// Task 8: form with a number 100-5000 -> products whose total quantity sold is above it
require_once 'auth.php';
require_once 'config.php';
require_once 'validate.php';
include 'includes/header.php';

$error = "";
$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST['number'];
    $error = validateNumber($num, 100, 5000);

    if ($error == "") {
        $num = (int)$num;
        $sql = "SELECT p.name, SUM(od.quantity) AS total_qty
                FROM products p
                JOIN order_details od ON p.product_id = od.product_id
                GROUP BY p.product_id, p.name
                HAVING total_qty > $num";
        $result = $conn->query($sql);
    }
}
?>
<div class="content">
<h2>Products With Total Quantity Sold Above a Number</h2>
<form method="post" action="">
  Enter a number (100 - 5000): <input type="text" name="number">
  <input type="submit" value="Show">
</form>

<?php if ($error != "") { ?>
  <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($result) { ?>
<table border="1" cellpadding="8">
<tr><th>Product</th><th>Total Quantity Sold</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr><td><?php echo htmlspecialchars($row['name']); ?></td><td><?php echo $row['total_qty']; ?></td></tr>
<?php } ?>
</table>
<?php } ?>
</div>
<?php include 'includes/footer.php'; ?>
