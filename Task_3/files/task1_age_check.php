<?php
// Task 1: Check user age to allow or deny login

$age = 20; // change this value to test

if ($age >= 18) {
    echo "Welcome! You are allowed to login.";
} else {
    echo "Sorry, you are not allowed to login. You must be 18 or older.";
}
?>
