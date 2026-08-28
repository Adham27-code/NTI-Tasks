<?php
// Task 9: Show each value from the array. If the value is a Boolean,
// show it as Yes/No instead of true/false. Done once with "for" and once with "while".

$tests = array(1, "tariq", 1.5, true, 7, 's', false);

echo "Using for loop:<br>";
for ($i = 0; $i < count($tests); $i++) {
    if (is_bool($tests[$i])) {
        echo $tests[$i] ? "Yes" : "No";
    } else {
        echo $tests[$i];
    }
    echo "<br>";
}

echo "<br>Using while loop:<br>";
$i = 0;
while ($i < count($tests)) {
    if (is_bool($tests[$i])) {
        echo $tests[$i] ? "Yes" : "No";
    } else {
        echo $tests[$i];
    }
    echo "<br>";
    $i++;
}
?>
