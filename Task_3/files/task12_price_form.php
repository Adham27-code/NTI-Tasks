<?php
// Task 12: Price calculator with discount, using a POST form

$total = 0;
$discount = 0;
$finalPrice = 0;
$error = "";
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $submitted = true;
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    if (!is_numeric($price) || !is_numeric($qty)) {
        $error = "You must enter numbers only.";
    } elseif ($price < 0 || $qty < 0) {
        $error = "Negative numbers are not allowed.";
    } else {
        $total = $price * $qty;

        if ($total < 1000) {
            $discount = $total * 0.10; // 10% discount
        } else {
            $discount = $total * 0.15; // 15% discount
        }

        $finalPrice = $total - $discount;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Price Calculator</title>
</head>
<body>

    <h2>Price Calculator</h2>

    <form method="post" action="">
        Product Price: <br>
        <input type="text" name="price"><br><br>

        Quantity: <br>
        <input type="text" name="qty"><br><br>

        <input type="submit" value="Calculate">
    </form>

    <?php if ($error != "") { ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } elseif ($submitted) { ?>
        <h3>Result:</h3>
        <p>Total before discount: <?php echo $total; ?></p>
        <p>Discount amount: <?php echo $discount; ?></p>
        <p>Total after discount: <?php echo $finalPrice; ?></p>
    <?php } ?>

</body>
</html>
