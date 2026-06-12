<?php
include 'db.php';

if (isset($_GET['term'])) {
    $term = $conn->real_escape_string($_GET['term']);
    $query = $conn->query("SELECT name, price FROM products WHERE name LIKE '$term%' LIMIT 1");

    if ($row = $query->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(['name' => '', 'price' => '']);
    }
}
?>