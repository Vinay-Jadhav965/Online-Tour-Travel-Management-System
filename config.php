<?php
// Database Configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "tour_travel_db";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Start session
session_start();

// Base URL
define('BASE_URL', 'http://localhost/tour_travel_project/');
define('ADMIN_URL', 'http://localhost/tour_travel_project/admin/');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('Asia/Kolkata');
?>
