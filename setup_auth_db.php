<?php
include 'admin/db.php';

// Database Setup for Authentication System
// Read the SQL file
$sql = file_get_contents('auth.sql');

if ($conn->multi_query($sql)) {
    echo "Tables created successfully.<br>";
    // Flush multi_queries
    do {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    } while ($conn->more_results() && $conn->next_result());
} else {
    echo "Error creating tables: " . $conn->error . "<br>";
}

// Insert Default Admin
// Default: admin / admin123
$default_username = 'admin';
$default_email = 'admin@nook.com'; // Default placeholder email
$default_password = 'admin123';
$hashed_password = password_hash($default_password, PASSWORD_DEFAULT);

// Check if admin exists
$checkSql = "SELECT * FROM admins WHERE username = '$default_username'";
$result = $conn->query($checkSql);

if ($result->num_rows == 0) {
    $insertSql = "INSERT INTO admins (username, email, password) VALUES ('$default_username', '$default_email', '$hashed_password')";
    if ($conn->query($insertSql) === TRUE) {
        echo "Default admin user created successfully (User: admin, Pass: admin123).";
    } else {
        echo "Error creating default admin: " . $conn->error;
    }
} else {
    echo "Default admin already exists.";
}

$conn->close();
?>