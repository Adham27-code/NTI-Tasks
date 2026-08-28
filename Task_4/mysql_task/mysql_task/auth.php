<?php
// Task 11: protects pages so only logged in users can view them
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}
?>
