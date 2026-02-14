<?php
// Database connection details
$servername = "localhost";
$username = "root";  // Update this as per your database credentials
$password = "";  // Update this as per your database credentials
$dbname = "CostCircuit";  // The name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

