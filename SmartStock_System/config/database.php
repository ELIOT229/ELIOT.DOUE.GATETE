<?php
session_start();

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'StockDB';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to check if user is logged in
function isLoggedIn() {
    if (isset($_SESSION['user_id']) && isset($_COOKIE['user_login'])) {
        return true;
    }
    return false;
}

// Function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: index.php");
        exit();
    }
}
?>