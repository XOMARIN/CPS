<?php
$servername = "127.0.0.1:3306";
$username = "root";       // default for XAMPP
$password = "";           // default for XAMPP
$dbname = "shivani";   // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
