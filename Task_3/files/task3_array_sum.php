<?php
// Task 3: Function that takes an array of numbers and returns their sum

function getSum($arr) {
    $sum = 0;
    foreach ($arr as $value) {
        $sum += $value;
    }
    return $sum;
}

$numbers = array(1, 2, 3, 4, 5);
echo "Sum: " . getSum($numbers);
?>
