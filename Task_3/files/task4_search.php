<?php
// Task 4: Search for a film in the array (yes/no), break when found

$films = array("Fast", "Predestination", "Persuit", "Prestige");
$keyword = "avatar";

$result = "no";

foreach ($films as $film) {
    if ($film == $keyword) {
        $result = "yes";
        break; // stop the loop once found
    }
}

echo $result;
?>
