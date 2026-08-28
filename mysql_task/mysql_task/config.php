<?php
// Database connection settings - change these to match your local MySQL setup
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "mysql_task_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
