<?php
$conn = new mysqli("localhost", "egotechw_user", "F132Randiwela#", "egotechw_pos");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>