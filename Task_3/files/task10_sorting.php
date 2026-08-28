<?php
// Task 10: Sort an array of numbers (ascending)

$tests = array(6, 4, 9, 3, 12, 8, 7);

sort($tests); // built-in PHP sort function

echo implode(" ", $tests);

// Note: you could also reuse the RouteBubble() function from Task 5
// to sort this array manually instead of using sort().
?>
