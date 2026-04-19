<?php
$host = "sql101.infinityfree.com";
$user = "if0_38635581"; // Change if needed
$pass = "5sLJGCzeywRGd"; // Change if needed
$dbname = "if0_38635581_sp_attendance"; // Change to your actual database name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
