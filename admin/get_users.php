<?php
$conn = new mysqli("localhost", "root", "", "foodiefy");

$result = $conn->query("SELECT id, username, email, created_at FROM customers ORDER BY id DESC");

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode($users);
