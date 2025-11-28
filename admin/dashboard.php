<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// DB Connection
$conn = new mysqli("localhost", "root", "", "foodiefy");
if ($conn->connect_error) {
    die("DB failed: " . $conn->connect_error);
}

// Summary counts
$totalAdmins = $conn->query("SELECT COUNT(*) as count FROM admins")->fetch_assoc()['count'];
$totalCustomers = $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'];
$totalOrders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];

// Total revenue & orders
$result = $conn->query("SELECT SUM(total_amount) AS total_sales FROM orders");
$total_sales = $result->fetch_assoc()['total_sales'] ?? 0;

// Orders by status
$status_query = $conn->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status");
$order_status_counts = [];
while ($row = $status_query->fetch_assoc()) {
    $order_status_counts[$row['status']] = $row['count'];
}

// Recent orders
$recentOrders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");

// Top-selling products
$top_products_query = $conn->query("
    SELECT product_name, SUM(quantity) AS total_qty, SUM(price*quantity) AS total_amount 
    FROM order_items 
    GROUP BY product_name 
    ORDER BY total_qty DESC 
    LIMIT 5
");

// Daily sales
$daily_query = $conn->query("
    SELECT DATE(created_at) AS day, SUM(total_amount) AS daily_total 
    FROM orders 
    GROUP BY DATE(created_at)
    ORDER BY day ASC
");
$daily_sales = [];
while ($row = $daily_query->fetch_assoc()) {
    $daily_sales[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        body { background: lightgoldenrodyellow; display: flex; min-height:100vh; overflow: hidden; }

        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #f4a261, burlywood);
            padding: 25px 20px;
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 3px 0 15px rgba(0,0,0,0.2);
            position: fixed;
            left: 0; top:0; bottom:0;
            z-index:200;
        }
        .sidebar h2 { margin-bottom:30px; font-size:24px; text-align:center; font-weight:600; }
        .menu { display:flex; flex-direction:column; gap:12px; }
        .menu a { text-decoration:none; color:#cfd6e1; font-size:16px; padding:12px 15px; border-radius:8px; display:flex; align-items:center; gap:10px; transition:0.25s; }
        .menu a:hover { background: rgba(255,255,255,0.12); transform: translateX(5px); color:#fff; }
        .menu a.active { background:#4f7fff; color:white; font-weight:600; box-shadow:0px 4px 12px rgba(0,0,0,0.2); }
        .logout-btn { margin-top:auto; background:#d9534f; padding:12px 15px; border-radius:8px; text-align:center; color:white; text-decoration:none; transition:0.25s; }
        .logout-btn:hover { background:#c9302c; }

        .topbar { position:fixed; top:0; left:250px; right:0; height:70px; background:#fff; display:flex; align-items:center; justify-content:space-between; padding:0 25px; box-shadow:0 2px 12px rgba(0,0,0,0.1); border-bottom:1px solid #e3e6ec; z-index:150; }
        .main { margin-left:250px; margin-top:70px; padding:40px; width:calc(100% - 250px); height:calc(100vh - 70px); overflow-y:auto; }

        .card { background:white; padding:20px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); margin-bottom:20px; }
        .summary-cards {display:flex; gap:20px; margin-bottom:30px;}
        .summary-cards .card {flex:1; text-align:center;}
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🥞 𝓕𝓸𝓸𝓭𝓲𝓮𝓯𝔂</h2>
    <div class="menu">
        <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="orders.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="admin_products.php"><i class="fa-solid fa-box"></i> Products</a>
        <a href="sales.php"><i class="fa-solid fa-chart-bar"></i> Sales</a>
        <a href="users.php"><i class="fa-solid fa-users"></i> Users</a>
    </div>
    <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="topbar">
    <h2>Dashboard</h2>
    <div class="profile"><span style="font-weight:bold;">Hello, <?php echo $_SESSION['admin_username']; ?></span></div>
</div>

<div class="main">
    

    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card bg-primary text-white"><h5>Admins</h5><h3><?php echo $totalAdmins; ?></h3></div>
        <div class="card bg-success text-white"><h5>Customers</h5><h3><?php echo $totalCustomers; ?></h3></div>
        <div class="card bg-warning text-white"><h5>Orders</h5><h3><?php echo $totalOrders; ?></h3></div>
    </div>

    <!-- Total Revenue & Orders by Status -->
    <div class="row mb-4">
        <div class="col-md-4"><div class="card"><h5>Total Revenue</h5><h3>₱<?= number_format($total_sales,2) ?></h3></div></div>
        <div class="col-md-4"><div class="card"><h5>Orders by Status</h5>
            <ul class="list-unstyled mb-0">
                <li>Pending: <?= $order_status_counts['Pending'] ?? 0 ?></li>
                <li>Processing: <?= $order_status_counts['Processing'] ?? 0 ?></li>
                <li>Completed: <?= $order_status_counts['Completed'] ?? 0 ?></li>
                <li>Cancelled: <?= $order_status_counts['Cancelled'] ?? 0 ?></li>
            </ul>
        </div></div>
    </div>

    <!-- Recent Orders Table -->
    <div class="card mb-4">
        <h4>Recent Orders</h4>
        <table class="table table-bordered mt-2">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User Name</th>
                    <th>Full Name</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Items</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = $recentOrders->fetch_assoc()): ?>
                    <?php
                        $orderId = $order['id'];
                        $itemsQuery = $conn->query("SELECT product_name, price FROM order_items WHERE order_id = $orderId");
                        $items = [];
                        while($item = $itemsQuery->fetch_assoc()){
                            $items[] = $item['product_name'] . " ($" . $item['price'] . ")";
                        }
                    ?>
                    <tr>
                        <td><?php echo $orderId; ?></td>
                        <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['fullname']); ?></td>
                        <td>$<?php echo $order['total_amount']; ?></td>
                        <td><?php echo $order['status']; ?></td>
                        <td><?php echo implode(", ", $items); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Top Products & Daily Sales Chart -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <h5>Top 5 Selling Products</h5>
                <table class="table table-bordered mt-2">
                    <thead><tr><th>Product</th><th>Quantity Sold</th><th>Total Amount</th></tr></thead>
                    <tbody>
                        <?php while($product = $top_products_query->fetch_assoc()): ?>
                            <tr>
                                <td><?= $product['product_name'] ?></td>
                                <td><?= $product['total_qty'] ?></td>
                                <td>₱<?= number_format($product['total_amount'],2) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <h5>Daily Sales</h5>
                <canvas id="dailySalesChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('dailySalesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: [<?php foreach($daily_sales as $d) echo '"' . $d['day'] . '",'; ?>],
        datasets: [{
            label: 'Daily Sales (₱)',
            data: [<?php foreach($daily_sales as $d) echo $d['daily_total'] . ','; ?>],
            borderColor: '#4f7fff',
            backgroundColor: 'rgba(79,127,255,0.2)',
            fill: true,
            tension: 0.3
        }]
    },
    options: { responsive:true, plugins:{legend:{display:true}}, scales:{y:{beginAtZero:true}} }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
