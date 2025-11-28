<?php
$conn = new mysqli("localhost", "root", "", "foodiefy");

$id = $_GET["id"];
$conn->query("DELETE FROM products WHERE id=$id");

header("Location: admin_products.php");
exit;
?>
