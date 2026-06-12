<?php
// db_connect.php

$servername = "localhost";
$username = "egotechw_user_bakery_db";
$password = "F132Randiwela#"; // Your MySQL root password, often empty in a default XAMPP setup
$dbname = "egotechw_bakery_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>