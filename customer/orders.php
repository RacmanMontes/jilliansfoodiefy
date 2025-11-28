<?php
session_start();

if(!isset($_SESSION['user_name'])){
    header("Location: ../login.html"); 
    exit;
}

$userName = $_SESSION['user_name'];

// Database connection
$conn = new mysqli("localhost", "root", "", "foodiefy");
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

// Handle cancel request
if(isset($_POST['cancel_order'])){
    $order_id = intval($_POST['order_id']);
    $update = $conn->prepare("UPDATE orders SET status = 'Cancelled' WHERE id = ? AND user_name = ?");
    $update->bind_param("is", $order_id, $userName);
    $update->execute();
    $update->close();
    header("Location: orders.php"); // Refresh page after cancel
    exit;
}

// ---------------- FILTER LOGIC ----------------
$filter_status = $_GET['status'] ?? '';

if ($filter_status !== '') {
    // Filter by selected status
    $sql = "SELECT * FROM orders WHERE user_name = ? AND status = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $userName, $filter_status);
} else {
    // Show all orders
    $sql = "SELECT * FROM orders WHERE user_name = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userName);
}

$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Foodiefy Dashboard</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
/* ---------------- SIDEBAR ---------------- */
#sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 60px;
    height: 100vh;
    background: #222;
    padding-top: -10px;
    z-index: 1000;
    overflow: hidden;
   
    box-shadow: 2px 0 10px rgba(0,0,0,0.2);
}
#sidebar:hover { width: 220px; }

#sidebar a {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 14px 20px;
    text-decoration: none;
    color: #ffc857;
    font-size: 18px;
    white-space: nowrap;
    transition: background .2s, color .2s;
}
#sidebar a:hover { background: #333; color: white; }

#sidebar i { 
    width: 30px;
    text-align: center; 
    font-size: 22px; 
    color: #ffc857; 
    margin-top: 0px;
}

/* Sidebar text tooltip */
#sidebar a span { opacity: 0; transition: opacity 0.3s; }
#sidebar:hover a span { opacity: 1; }

/* ---------------- USER PROFILE ---------------- */
#sidebar .user-profile {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px 0;
    border-bottom: 1px solid #333;
    transition: all 0.3s ease;
}

.profile-img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    transition: all 0.3s ease;
}

.default-user-icon {
    font-size: 50px;
    color: #ffc857;
    transition: all 0.3s ease;
}

/* Grow icon on hover */
#sidebar:hover .profile-img,
#sidebar:hover .default-user-icon {
    margin-top: -10px;
    width: 80px;
    height: 80px;
    font-size: 80px;
}

/* Show name and email only when expanded */
#sidebar .user-profile h4,
#sidebar .user-profile p {
    opacity: 0;
    transition: opacity 0.3s;
    margin: 5px 0 0;
}

#sidebar:hover .user-profile p {
    opacity: 1;
    color: #fff;
}
#sidebar:hover .user-profile h4{
 margin-top: 30px;
    opacity: 1;
    color: #fff;
}

/* Text styling */
#sidebar .user-profile h4 { font-size: 16px; font-weight: 500; }
#sidebar .user-profile p { font-size: 12px; color: #bbb; }

/* ---------------- MAIN CONTENT ---------------- */
#main-content { 
    margin-left: 70px; 
    padding: 30px;
    transition: margin-left .3s;
}
#sidebar:hover + #main-content { margin-left: 220px; }

/* ---------------- HEADER ---------------- */
header {
    position: sticky;
    top: 0;
    z-index: 900;
    padding: 20px 0;
    background: #f4a261;
    color: white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    display: flex;
    justify-content: center;
    align-items: center;
}
header h1 { margin: 0; font-size: 1.8rem; text-align: center; }
#sidebar:hover ~ header { margin-left: 220px; }

/* ---------------- ORDERS ---------------- */
.order-card {margin-bottom: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);}
.order-header {display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; background: #f4a261; color: white; border-top-left-radius:12px; border-top-right-radius:12px;}
.order-items {padding: 15px 20px;}
.order-item {display: flex; align-items: center; margin-bottom: 10px;}
.order-item img {width: 60px; height: 60px; object-fit: cover; border-radius: 5px; margin-right: 15px;}
.status-badge {padding: 5px 10px; border-radius: 5px; font-weight: bold;}
.status-pending {background-color: orange; color: white;}
.status-processing {background-color: blue; color: white;}
.status-completed {background-color: green; color: white;}
.status-cancelled {background-color: red; color: white;}
.cancel-btn {margin-top: 10px;}

/* ---------------- Responsive ---------------- */
@media (max-width: 768px) {
    #sidebar { width: 0; }
    #sidebar:hover { width: 180px; }
    #main-content { margin-left: 0; }
    #sidebar:hover + #main-content { margin-left: 180px; }
}
.x{
    margin-top: 50px;
}
</style>
</head>
<body>

<!-- ---------------- SIDEBAR ---------------- -->
<div id="sidebar">
    <div class="user-profile">
        <?php if (!empty($_SESSION['user_photo'])): ?>
            <img src="<?= $_SESSION['user_photo'] ?>" class="profile-img" alt="User">
        <?php else: ?>
            <i class="bi bi-person-circle default-user-icon"></i>
        <?php endif; ?>
        <h4><?= $_SESSION['user_name'] ?? "Guest" ?></h4>
        
    </div>
    <div class="x">
        <a href="index.php"><i class="fas fa-utensils"></i><span>Menu</span></a>
        <a href="orders.php"><i class="fas fa-history"></i><span>Orders</span></a>
        <a href="#" id="logoutBtn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
    </div>
</div>

<!-- ---------------- HEADER ---------------- -->
<header>
  <h1>🥞 𝓕𝓸𝓸𝓭𝓲𝓮𝓯𝔂</h1>
</header>

<!-- ---------------- MAIN CONTENT ---------------- -->
<div id="main-content">
    

    <section id="orders" class="ms-auto">
    <div class="d-flex justify-content-between align-items-center mb-4">
    
    <h2 class="m-0">My Orders</h2>

    <form method="get" id="filterForm" class="d-flex align-items-center">
        <label for="status" class="form-label me-2 m-0">
            <strong>Filter:</strong>
        </label>

        <select name="status" id="status" class="form-select w-auto">
            <option value="">All</option>
            <option value="Pending" <?= ($filter_status=='Pending') ? 'selected' : '' ?>>Pending</option>
            <option value="Processing" <?= ($filter_status=='Processing') ? 'selected' : '' ?>>Processing</option>
            <option value="Completed" <?= ($filter_status=='Completed') ? 'selected' : '' ?>>Completed</option>
            <option value="Cancelled" <?= ($filter_status=='Cancelled') ? 'selected' : '' ?>>Cancelled</option>
        </select>
    </form>

</div>


        <?php if($result->num_rows == 0): ?>
            <p>You have no orders yet.</p>
        <?php else: ?>
            <div class="row">
            <?php while($order = $result->fetch_assoc()): ?>
                <?php
                $stmt2 = $conn->prepare("SELECT oi.*, p.image_url FROM order_items oi LEFT JOIN products p ON oi.product_name = p.name WHERE order_id = ?");
                $stmt2->bind_param("i", $order['id']);
                $stmt2->execute();
                $items = $stmt2->get_result();

                $status_class = match($order['status']){
                    'Pending' => 'status-pending',
                    'Processing' => 'status-processing',
                    'Completed' => 'status-completed',
                    'Cancelled' => 'status-cancelled',
                    default => 'status-pending'
                };
                ?>
                <div class="col-md-6">
                    <div class="card order-card">
                        <div class="order-header">
                            <div>
                                <strong>Order #<?= $order['id'] ?></strong><br>
                                <small><?= $order['created_at'] ?></small>
                            </div>
                            <span class="status-badge <?= $status_class ?>"><?= $order['status'] ?></span>
                        </div>
                        <div class="order-items">
                            <p><strong>Total:</strong> ₱<?= number_format($order['total_amount'],2) ?></p>
                            <p><strong>Full Name:</strong> <?= $order['fullname'] ?><br>
                            <strong>Address:</strong> <?= $order['address'] ?><br>
                            <strong>Phone:</strong> <?= $order['phone'] ?><br>
                            <strong>Payment:</strong> <?= $order['payment_method'] ?></p>
                            <hr>
                            <p><strong>Items:</strong></p>
                            <?php while($item = $items->fetch_assoc()): ?>
                                <div class="order-item">
                                    <?php if(!empty($item['image_url'])): ?>
                                        <img src="<?= $item['image_url'] ?>" alt="<?= $item['product_name'] ?>">
                                    <?php endif; ?>
                                    <div>
                                        <?= $item['product_name'] ?> x <?= $item['quantity'] ?> - ₱<?= number_format($item['price'] * $item['quantity'],2) ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>

                            <?php if($order['status'] !== 'Completed' && $order['status'] !== 'Cancelled'): ?>
                                <form method="post" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <button type="submit" name="cancel_order" class="btn btn-danger cancel-btn">Cancel Order</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php $stmt2->close(); ?>
            <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Logout redirect
document.getElementById("logoutBtn").addEventListener("click", ()=> {
    window.location.href = 'auth/logout.php';
});
document.getElementById("status").addEventListener("change", function () {
    document.getElementById("filterForm").submit();
});
</script>
</body>
</html>
