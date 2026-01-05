<?php
session_start();

function isLoggedIn()
{
    return isset($_SESSION['user_id']) || isset($_SESSION['admin_id']);
}

function isAdmin()
{
    return isset($_SESSION['admin_id']);
}

function isUser()
{
    return isset($_SESSION['user_id']);
}

function requireAdmin()
{
    if (!isAdmin()) {
        header("Location: ../login.php");
        exit();
    }
}

function requireUser()
{
    if (!isUser()) {
        header("Location: ../login.php");
        exit();
    }
}
?>