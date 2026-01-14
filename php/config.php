<?php
$host = "crud_operations";        // Docker service name for MySQL
$user = "root";      // MySQL username
$password = "mo-mysql-143"; // MySQL root password (what you set in docker-compose.yml)
$dbname = "student_db";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
