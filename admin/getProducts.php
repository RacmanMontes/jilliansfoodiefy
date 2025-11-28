<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "foodiefy");

$result = $conn->query("SELECT * FROM products ORDER BY category, name");
$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
?>
