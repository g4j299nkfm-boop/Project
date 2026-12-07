<?php
// Lesson: DB Connection Part 1. Use the name shown in phpMyAdmin.
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Velora";

// Extra: return false instead of throwing on connection errors (PHP 8).
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($servername, $username, $password, $dbname);
if ($conn == false) {
    $db_error = "Could not connect to MySQL. Check db.php and phpMyAdmin.";
} else {
    mysqli_set_charset($conn, "utf8mb4");
}
