<?php
session_start();
include 'admin/db.php';

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'login') {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];

        // Check Admin
        $sql = "SELECT * FROM admins WHERE email = '$email' OR username = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_username'] = $row['username'];
                $_SESSION['role'] = 'admin';
                header("Location: admin/indexadmin.php");
                exit();
            }
        }

        // Check User
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['role'] = 'user';
                header("Location: user/index.php");
                exit();
            }
        }

        // Failed
        header("Location: login.php?error=Invalid credentials! Register if you don't have an account");
        exit();
    }

    if ($action == 'register') {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            header("Location: login.php?register_error=Passwords do not match");
            exit();
        }

        // Check if email exists
        $check_sql = "SELECT * FROM users WHERE email = '$email'";
        if ($conn->query($check_sql)->num_rows > 0) {
            header("Location: login.php?register_error=Account already exists");
            exit();
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (email, password) VALUES ('$email', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            header("Location: login.php?success=Registration successful! Please login.");
            exit();
        } else {
            header("Location: login.php?register_error=Error creating account");
            exit();
        }
    }

    // Change Password (Admin)
    if ($action == 'change_password') {
        if (!isAdmin()) {
            header("Location: login.php");
            exit();
        }

        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $admin_id = $_SESSION['admin_id'];

        if ($new_password !== $confirm_password) {
            header("Location: admin/admin_profile.php?error=New passwords do not match");
            exit();
        }

        // Verify current password
        $sql = "SELECT password FROM admins WHERE id = '$admin_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if (password_verify($current_password, $row['password'])) {
            $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE admins SET password = '$new_hashed' WHERE id = '$admin_id'";
            if ($conn->query($update_sql)) {
                header("Location: admin/admin_profile.php?success=Password updated successfully");
            } else {
                header("Location: admin/admin_profile.php?error=Error updating password");
            }
        } else {
            header("Location: admin/admin_profile.php?error=Incorrect current password");
        }
        exit();
    }

    // Add Admin
    if ($action == 'add_admin') {
        if (!isAdmin()) {
            header("Location: login.php");
            exit();
        }

        $username = sanitize($_POST['username']);
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];

        // Check exists
        $check = $conn->query("SELECT * FROM admins WHERE email = '$email' OR username = '$username'");
        if ($check->num_rows > 0) {
            header("Location: admin/admin_profile.php?error=Admin already exists");
            exit();
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (username, email, password) VALUES ('$username', '$email', '$hashed')";

        if ($conn->query($sql)) {
            header("Location: admin/admin_profile.php?success=New admin added");
        } else {
            header("Location: admin/admin_profile.php?error=Error adding admin");
        }
        exit();
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    // header("Location: login.php");
    header("Location: user/index.php");
    exit();
}
?>