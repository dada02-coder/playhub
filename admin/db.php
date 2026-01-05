<?php
// Database Configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "nook_store";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/**
 * Sanitize input to prevent XSS and SQL Injection
 * @param string $data
 * @return string
 */
function sanitize($data)
{
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}
?>

