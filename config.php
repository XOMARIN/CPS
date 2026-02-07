<?php
// Load environment variables
require_once __DIR__ . '/env.php';

// Database configuration from environment
$servername = env('DB_HOST', '127.0.0.1:3306');
$username = env('DB_USERNAME', 'root');
$password = env('DB_PASSWORD', '');
$dbname = env('DB_NAME', 'CPS');

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>