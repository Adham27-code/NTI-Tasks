<?php
// Task 9: form sends a city name -> shows the top 3 richest customers in that city
require_once 'auth.php';
require_once 'config.php';
require_once 'validate.php';
include 'includes/header.php';

$error = "";
$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city = $_POST['city'];
    $error = validateText($city, 30);

    if ($error == "") {
        $safeCity = cleanInput($conn, $city);
        $sql = "SELECT name, salary FROM customers WHERE city = '$safeCity' ORDER BY salary DESC LIMIT 3";
        $result = $conn->query($sql);
    }
}
?>
<div class="content">
<h2>Top 3 Richest People in a City</h2>
<form method="post" action="">
  City: <input type="text" name="city">
  <input type="submit" value="Show">
</form>

<?php if ($error != "") { ?>
  <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($result && $result->num_rows > 0) { ?>
<table border="1" cellpadding="8">
<tr><th>Name</th><th>Salary</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr><td><?php echo htmlspecialchars($row['name']); ?></td><td><?php echo $row['salary']; ?></td></tr>
<?php } ?>
</table>
<?php } elseif ($result) { ?>
  <p>No customers found in this city.</p>
<?php } ?>
</div>
<?php include 'includes/footer.php'; ?>
