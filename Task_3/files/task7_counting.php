<?php
// Task 7: Count how many times a film is repeated in the array

$films = array("avatar", "Prestige", "avatar", "Prestige");
$keyword = "avatar";

$count = 0;
foreach ($films as $film) {
    if ($film == $keyword) {
        $count++;
    }
}

echo "Repeated " . $count . " times";
?>
