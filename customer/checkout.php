<?php
session_start();

if(!isset($_SESSION['user_name'])){
    header("Location: ../index.html");
    exit;
}


$userName = $_SESSION['user_name'];

// Database connection – adjust credentials to your server
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "foodiefy"; // replace with your DB name

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);
if($conn->connect_error){
    die("Database connection failed: " . $conn->connect_error);
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fullname = $_POST['fullname'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $payment = $_POST['payment_method'];
    $cart = json_decode($_POST['cart'], true);

    if(empty($cart)){
        echo "<script>alert('Your cart is empty!'); window.location.href='index.php';</script>";
        exit;
    }

    $subtotal = 0;
    foreach($cart as $item){
        $subtotal += $item['price'] * $item['qty'];
    }
    $tax = $subtotal * 0.1;
    $total = $subtotal + $tax;

    // Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_name, fullname, address, phone, payment_method, total_amount, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssd", $userName, $fullname, $address, $phone, $payment, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // Insert order items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, quantity) VALUES (?, ?, ?, ?)");
    foreach($cart as $item){
        $stmt->bind_param("isdi", $order_id, $item['name'], $item['price'], $item['qty']);
        $stmt->execute();
    }
    $stmt->close();
    $conn->close();

    echo "<script>alert('Order placed successfully!'); localStorage.removeItem('cart'); window.location.href='orders.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Foodiefy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">Checkout</h2>

    <!-- Cart items -->
    <div id="cartItems"></div>

    <!-- Checkout form -->
    <form method="POST" id="checkoutForm">
        <input type="hidden" name="cart" id="cartInput">
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="fullname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Payment Method</label>
            <select name="payment_method" class="form-control" required>
                <option value="Cash on Delivery">Cash on Delivery</option>
                <option value="GCash">GCash</option>
                <option value="PayMaya">PayMaya</option>
            </select>
        </div>
        <button type="submit" class="btn btn-warning w-100">Place Order</button>
    </form>
</div>

<script>
// Load cart from localStorage
let cart = JSON.parse(localStorage.getItem('cart')) || [];
const cartItemsEl = document.getElementById("cartItems");
const cartInput = document.getElementById("cartInput");

function renderCart(){
    if(cart.length === 0){
        cartItemsEl.innerHTML = "<p>Your cart is empty!</p>";
        return;
    }

    let html = '<ul class="list-group mb-4">';
    let subtotal = 0;
    cart.forEach(item => {
        subtotal += item.price * item.qty;
        html += `<li class="list-group-item d-flex justify-content-between align-items-center">
                    ${item.name} x ${item.qty}
                    <span>₱${(item.price*item.qty).toFixed(2)}</span>
                 </li>`;
    });

    const tax = subtotal*0.1;
    const total = subtotal+tax;

    html += `<li class="list-group-item d-flex justify-content-between align-items-center">
                Subtotal
                <span>₱${subtotal.toFixed(2)}</span>
             </li>`;
    html += `<li class="list-group-item d-flex justify-content-between align-items-center">
                Tax (10%)
                <span>₱${tax.toFixed(2)}</span>
             </li>`;
    html += `<li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                Total
                <span>₱${total.toFixed(2)}</span>
             </li>`;
    html += '</ul>';

    cartItemsEl.innerHTML = html;
    cartInput.value = JSON.stringify(cart);
}

renderCart();
</script>
</body>
</html>
