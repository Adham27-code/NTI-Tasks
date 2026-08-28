<?php
// Task 6: form with one input (customer name) -> shows all customers containing that name
require_once 'auth.php';
require_once 'config.php';
require_once 'validate.php';
include 'includes/header.php';

$error = "";
$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $error = validateText($name, 30);

    if ($error == "") {
        $safeName = cleanInput($conn, $name);
        $sql = "SELECT customer_id, name, city FROM customers WHERE name LIKE '%$safeName%'";
        $result = $conn->query($sql);
    }
}
?>
<div class="content">
<h2>Search Customers by Name</h2>
<form method="post" action="">
  Name: <input type="text" name="name">
  <input type="submit" value="Search">
</form>

<?php if ($error != "") { ?>
  <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($result && $result->num_rows > 0) { ?>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th><th>City</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr><td><?php echo $row['customer_id']; ?></td><td><?php echo htmlspecialchars($row['name']); ?></td><td><?php echo htmlspecialchars($row['city']); ?></td></tr>
<?php } ?>
</table>
<?php } elseif ($result) { ?>
  <p>No customers found.</p>
<?php } ?>
</div>
<?php include 'includes/footer.php'; ?>
