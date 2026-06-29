<?php
// includes/db_connection.php - Database connection

$host = "localhost";
$user = "root";
$password = "";
$database = "komucollege-fieldmanagment";

// Create connection
$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8mb4
mysqli_set_charset($conn, "utf8mb4");

// Return connection
return $conn;
?>