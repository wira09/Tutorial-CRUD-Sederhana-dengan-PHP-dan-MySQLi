<?php
// Database configuration
$hostname = 'localhost';
$port = 3306;
$username = 'root';
$password = '';
// Database name
$dbname = 'crud';

// Create connection
$conn = new mysqli($hostname, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
