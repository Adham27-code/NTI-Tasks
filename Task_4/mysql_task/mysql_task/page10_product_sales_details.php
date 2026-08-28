<?php
// Task 10: form sends a product ID -> shows how many times it sold, which orders,
// and the names of everyone who bought it, from richest to poorest
require_once 'auth.php';
require_once 'config.php';
require_once 'validate.php';
include 'includes/header.php';

$error = "";
$product = null;
$timesSold = 0;
$orderIds = array();
$buyers = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productId = $_POST['product_id'];
    $error = validateNumber($productId, 1);

    if ($error == "") {
        $productId = (int)$productId;

        $prodResult = $conn->query("SELECT name FROM products WHERE product_id = $productId");
        if ($prodResult && $prodResult->num_rows > 0) {
            $product = $prodResult->fetch_assoc();

            $countResult = $conn->query("SELECT COUNT(*) AS cnt FROM order_details WHERE product_id = $productId");
            $timesSold = $countResult->fetch_assoc()['cnt'];

            $ordersResult = $conn->query("SELECT DISTINCT order_id FROM order_details WHERE product_id = $productId");
            while ($row = $ordersResult->fetch_assoc()) {
                $orderIds[] = $row['order_id'];
            }

            $buyersSql = "SELECT DISTINCT c.name, c.salary
                          FROM customers c
                          JOIN orders o ON c.customer_id = o.customer_id
                          JOIN order_details od ON o.order_id = od.order_id
                          WHERE od.product_id = $productId
                          ORDER BY c.salary DESC";
            $buyersResult = $conn->query($buyersSql);
            while ($row = $buyersResult->fetch_assoc()) {
                $buyers[] = $row['name'];
            }
        } else {
            $error = "No product found with this ID.";
        }
    }
}
?>
<div class="content">
<h2>Product Sales Details</h2>
<form method="post" action="">
  Product ID: <input type="text" name="product_id">
  <input type="submit" value="Show">
</form>

<?php if ($error != "") { ?>
  <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($product) { ?>
  <h3>Product: <?php echo htmlspecialchars($product['name']); ?></h3>
  <p>Times sold: <?php echo $timesSold; ?></p>
  <p>Order IDs: <?php echo implode(", ", $orderIds); ?></p>
  <p>Buyers (richest to poorest): <?php echo implode(", ", array_map('htmlspecialchars', $buyers)); ?></p>
<?php } ?>
</div>
<?php include 'includes/footer.php'; ?>
