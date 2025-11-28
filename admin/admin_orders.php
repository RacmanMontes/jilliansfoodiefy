<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// DB connection
$conn = new mysqli("localhost", "root", "", "foodiefy");
if($conn->connect_error){ die("DB failed: " . $conn->connect_error); }

// Handle status update
if(isset($_POST['update_status'])){
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    $stmt->close();
}

// Filters
$filter_status = $_GET['status'] ?? '';
$filter_customer = $_GET['customer'] ?? '';
$filter_date = $_GET['date'] ?? '';

$sql = "SELECT * FROM orders WHERE 1=1";
$params = [];
$types = "";

// Status filter
if($filter_status){
    $sql .= " AND status=?";
    $params[] = $filter_status;
    $types .= "s";
}

// Customer filter
if($filter_customer){
    $sql .= " AND user_name LIKE ?";
    $params[] = "%$filter_customer%";
    $types .= "s";
}

// Date filter
if($filter_date){
    $sql .= " AND DATE(created_at)=?";
    $params[] = $filter_date;
    $types .= "s";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if($params){
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Orders</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* {margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{display:flex;min-height:100vh;background:lightgoldenrodyellow;overflow:hidden;}
.sidebar{width:250px;background:linear-gradient(180deg,#f4a261,burlywood);padding:25px 20px;color:white;display:flex;flex-direction:column;position:fixed;left:0;top:0;bottom:0;z-index:200;}
.sidebar h2{margin-bottom:30px;font-size:24px;text-align:center;font-weight:600;}
.menu{display:flex;flex-direction:column;gap:12px;}
.menu a{text-decoration:none;color:#cfd6e1;font-size:16px;padding:12px 15px;border-radius:8px;display:flex;align-items:center;gap:10px;transition:.25s ease;}
.menu a:hover{background:rgba(255,255,255,0.12);transform:translateX(5px);color:#fff;}
.menu a.active{background:#4f7fff;color:white;font-weight:600;box-shadow:0px 4px 12px rgba(0,0,0,0.2);}
.logout-btn{margin-top:auto;background:#d9534f;padding:12px 15px;border-radius:8px;text-align:center;color:white;text-decoration:none;transition:.25s;}
.logout-btn:hover{background:#c9302c;}
.topbar{position:fixed;top:0;left:250px;right:0;height:70px;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 25px;box-shadow:0 2px 12px rgba(0,0,0,0.1);z-index:150;border-bottom:1px solid #e3e6ec;}
.main{margin-left:250px;margin-top:70px;padding:40px;width:calc(100% - 250px);height:calc(100vh - 70px);overflow-y:auto;}
table img {border-radius:8px;object-fit:cover;width:60px;height:60px;}
</style>
</head>
<body>

<div class="sidebar">
    <h2>🥞 Foodiefy</h2>
    <div class="menu">
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="admin_orders.php" class="active"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="admin_products.php"><i class="fa-solid fa-box"></i> Products</a>
        <a href="users.php"><i class="fa-solid fa-users"></i> Users</a>
    </div>
    <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="topbar">
    <h2>Orders Management</h2>
    <div class="profile">
        <span style="font-weight:bold;"> Hello, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
    </div>
</div>

<div class="main">
    <div class="container-fluid">

        <!-- Filter Form -->
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-3">
                <input type="text" name="customer" class="form-control" placeholder="Customer name" value="<?= htmlspecialchars($filter_customer) ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="Pending" <?= $filter_status=="Pending"?"selected":"" ?>>Pending</option>
                    <option value="Processing" <?= $filter_status=="Processing"?"selected":"" ?>>Processing</option>
                    <option value="Completed" <?= $filter_status=="Completed"?"selected":"" ?>>Completed</option>
                    <option value="Cancelled" <?= $filter_status=="Cancelled"?"selected":"" ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="<?= $filter_date ?>">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100" type="submit">Filter</button>
            </div>
        </form>

        <div class="accordion" id="ordersAccordion">
        <?php while($order = $orders->fetch_assoc()): ?>
        <?php
        // Fetch items and join products on product name
        $stmt2 = $conn->prepare("
            SELECT oi.*, p.image_url
            FROM order_items oi
            LEFT JOIN products p ON oi.product_name = p.name
            WHERE oi.order_id = ?
        ");
        $stmt2->bind_param("i",$order['id']);
        $stmt2->execute();
        $items = $stmt2->get_result();
        ?>
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading<?= $order['id'] ?>">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $order['id'] ?>">
                    Order #<?= $order['id'] ?> - <?= htmlspecialchars($order['user_name']) ?> - ₱<?= number_format($order['total_amount'],2) ?> - <?= $order['created_at'] ?>
                </button>
            </h2>
            <div id="collapse<?= $order['id'] ?>" class="accordion-collapse collapse">
                <div class="accordion-body">
                    <strong>Full Name:</strong> <?= htmlspecialchars($order['fullname']) ?><br>
                    <strong>Address:</strong> <?= htmlspecialchars($order['address']) ?><br>
                    <strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?><br>
                    <strong>Payment:</strong> <?= htmlspecialchars($order['payment_method']) ?><br>
                    <hr>
                    <strong>Items:</strong>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($item = $items->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?php if($item['image_url']): ?>
                                            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
                                        <?php else: ?>
                                            <span>No image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td>₱<?= number_format($item['price'],2) ?></td>
                                    <td>₱<?= number_format($item['price']*$item['quantity'],2) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <!-- Update Status Form -->
                    <form method="POST" class="row g-2">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <div class="col-md-6">
                            <select name="status" class="form-select">
                                <option value="Pending" <?= $order['status']=="Pending"?"selected":"" ?>>Pending</option>
                                <option value="Processing" <?= $order['status']=="Processing"?"selected":"" ?>>Processing</option>
                                <option value="Completed" <?= $order['status']=="Completed"?"selected":"" ?>>Completed</option>
                                <option value="Cancelled" <?= $order['status']=="Cancelled"?"selected":"" ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <button type="submit" name="update_status" class="btn btn-success w-100">Update Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php $stmt2->close(); endwhile; ?>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
