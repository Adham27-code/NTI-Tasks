<?php
// Task 6: Find the largest number in an array

$tests = array(5, 4, 9, 3, 1, 7, 5, 8, 6);

$max = $tests[0];
foreach ($tests as $value) {
    if ($value > $max) {
        $max = $value;
    }
}

echo "Max: " . $max;

// Note: PHP also has a built-in function max() that does this in one line:
// echo max($tests);
?>
