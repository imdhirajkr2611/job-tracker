<?php
// db_connect.php — single shared database connection
// Update these values to match your local MySQL/XAMPP setup

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";          // default XAMPP password is blank
$DB_NAME = "job_tracker";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
