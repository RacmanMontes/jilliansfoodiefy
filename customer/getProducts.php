<?php
include '../connection/conn.php';

// Fetch products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

$products = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Return JSON
header('Content-Type: application/json');
echo json_encode($products);

$conn->close();
?>
