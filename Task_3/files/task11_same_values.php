<?php
// Task 11: Find the common values between two arrays

$arr1 = array('a', 'b', 'c', 'd');
$arr2 = array('c', 'd', 'e', 'f');

$common = array_intersect($arr1, $arr2);

echo implode(" - ", $common);

// Manual way without array_intersect():
// $common2 = array();
// foreach ($arr1 as $val1) {
//     foreach ($arr2 as $val2) {
//         if ($val1 == $val2) {
//             $common2[] = $val1;
//         }
//     }
// }
// echo implode(" - ", $common2);
?>
