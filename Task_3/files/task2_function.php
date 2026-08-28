<?php
// Task 2: Function that takes 2 numbers and prints product, difference, and quotient

function calculate($a, $b) {
    $product = $a * $b;
    $difference = $a - $b;

    if ($b != 0) {
        $quotient = $a / $b;
    } else {
        $quotient = "Cannot divide by zero";
    }

    echo "Product: " . $product . "<br>";
    echo "Difference: " . $difference . "<br>";
    echo "Quotient: " . $quotient . "<br>";
}

calculate(10, 2); // example call
?>
