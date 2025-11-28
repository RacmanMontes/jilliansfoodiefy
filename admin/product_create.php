<?php


$conn = new mysqli("localhost", "root", "", "foodiefy");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin_products.php");
    exit;
}

$name = $_POST["name"] ?? null;
$description = $_POST["description"] ?? null;
$category = $_POST["category"] ?? null;
$price = $_POST["price"] ?? null;

$image_url = $_POST["image_url"] ?? null;

if (!$name || !$category || !$price || !$image_url) {
    die("Error: All required fields must be filled.");
}

$stmt = $conn->prepare("
    INSERT INTO products (name, category, description, price, image_url)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("sssds", $name, $category, $description, $price, $image_url);
$stmt->execute();

header("Location: admin_products.php");
exit;
?>
