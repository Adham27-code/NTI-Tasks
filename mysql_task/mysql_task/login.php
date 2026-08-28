<?php
// Task 11: login system - checks name + password against the customers table
session_start();
require_once 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $password = trim($_POST['password']);

    if ($name == "" || $password == "") {
        $error = "Please enter both name and password.";
    } else {
        $name = $conn->real_escape_string($name);
        $password = $conn->real_escape_string($password);

        $sql = "SELECT customer_id, name FROM customers WHERE name = '$name' AND password = '$password'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['customer_id'] = $row['customer_id'];
            $_SESSION['customer_name'] = $row['name'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Wrong name or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header">
  <h1>Login</h1>
</div>
<div class="form-box">
<?php if ($error != "") { ?>
  <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>
<form method="post" action="">
  Name: <br>
  <input type="text" name="name"><br><br>
  Password: <br>
  <input type="password" name="password"><br><br>
  <input type="submit" value="Login">
</form>
<p>Try: name = <b>Ahmed</b>, password = <b>123</b> (see database.sql)</p>
</div>
</body>
</html>
