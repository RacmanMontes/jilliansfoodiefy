<?php
$connection = new mysqli("localhost", "root", "", "foodiefy");

$username = "admin";
$email = "admin@gmail.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, email, password) 
        VALUES ('$username', '$email', '$password')";

if ($connection->query($sql)) {
    echo "Admin created!";
} else {
    echo "Error: " . $connection->error;
}
?>
