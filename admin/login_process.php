<?php
session_start();

$connection = new mysqli("localhost", "root", "", "foodiefy");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM admins WHERE email='$email' LIMIT 1";
$result = $connection->query($sql);

if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();

    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Incorrect password!";
    }
} else {
    echo "No admin found with that email!";
}
?>
