<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    // Not logged in, redirect to login page
    header("Location: login.html");
    exit();
}

echo "Welcome, " . htmlspecialchars($_SESSION['user_name']) . "!";
?>
