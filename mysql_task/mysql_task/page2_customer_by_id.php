<?php
// Task 2: form with one input (customer id) -> shows all data for that customer
require_once 'auth.php';
require_once 'config.php';
require_once 'validate.php';
include 'includes/header.php';

$error = "";
$customer = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['customer_id'];
    $error = validateNumber($id, 1);

    if ($error == "") {
        $id = (int)$id;
        $sql = "SELECT * FROM customers WHERE customer_id = $id";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $customer = $result->fetch_assoc();
        } else {
            $error = "No customer found with this ID.";
        }
    }
}
?>
<div class="content">
<h2>Search Customer by ID</h2>
<form method="post" action="">
  Customer ID: <input type="text" name="customer_id">
  <input type="submit" value="Search">
</form>

<?php if ($error != "") { ?>
  <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($customer) { ?>
<table border="1" cellpadding="8">
<tr><th>ID</th><td><?php echo $customer['customer_id']; ?></td></tr>
<tr><th>Name</th><td><?php echo htmlspecialchars($customer['name']); ?></td></tr>
<tr><th>City</th><td><?php echo htmlspecialchars($customer['city']); ?></td></tr>
<tr><th>Salary</th><td><?php echo $customer['salary']; ?></td></tr>
</table>
<?php } ?>
</div>
<?php include 'includes/footer.php'; ?>
