<?php

$conn = new mysqli("localhost", "root", "", "foodiefy");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin_products.php");
    exit;
}

$id = $_POST["id"] ?? null;
$name = $_POST["name"] ?? null;
$description = $_POST["description"] ?? null;
$category = $_POST["category"] ?? null;
$price = $_POST["price"] ?? null;
$image_url = $_POST["image_url"] ?? null;


if (!$id || !$name || !$category || !$price || !$image_url) {
    die("Error: All required fields must be filled.");
}

$stmt = $conn->prepare("
    UPDATE products
    SET name = ?, category = ?, description = ?, price = ?, image_url = ?
    WHERE id = ?
");

$stmt->bind_param("sssdsi", $name, $category, $description, $price, $image_url, $id);

$stmt->execute();

header("Location: admin_products.php");
exit;

?>
