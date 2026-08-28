<?php
// Task 7: select dropdown of cities -> shows customers in that city, sorted by name
require_once 'auth.php';
require_once 'config.php';
include 'includes/header.php';

$cities = $conn->query("SELECT DISTINCT city FROM customers ORDER BY city");

$result = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city = $conn->real_escape_string($_POST['city']);
    $sql = "SELECT customer_id, name FROM customers WHERE city = '$city' ORDER BY name";
    $result = $conn->query($sql);
}
?>
<div class="content">
<h2>Customers by City</h2>
<form method="post" action="">
  City:
  <select name="city">
    <?php while ($c = $cities->fetch_assoc()) { ?>
      <option value="<?php echo htmlspecialchars($c['city']); ?>"><?php echo htmlspecialchars($c['city']); ?></option>
    <?php } ?>
  </select>
  <input type="submit" value="Show">
</form>

<?php if ($result) { ?>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr><td><?php echo $row['customer_id']; ?></td><td><?php echo htmlspecialchars($row['name']); ?></td></tr>
<?php } ?>
</table>
<?php } ?>
</div>
<?php include 'includes/footer.php'; ?>
