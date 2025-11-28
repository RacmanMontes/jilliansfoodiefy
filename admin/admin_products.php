<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// DB connection
$conn = new mysqli("localhost", "root", "", "foodiefy");
if($conn->connect_error){ die("DB failed: " . $conn->connect_error); }

// Fetch all products
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");

// Fetch unique categories for filter
$categories_result = $conn->query("SELECT DISTINCT category FROM products");
$categories = [];
while($c = $categories_result->fetch_assoc()){
    $categories[] = $c['category'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins",sans-serif; }
        body { background: lightgoldenrodyellow; display: flex; min-height:100vh; }

        .sidebar {
            width:250px;
            background:linear-gradient(180deg,#f4a261,burlywood);
            padding:25px 20px;
            color:white;
            display:flex;
            flex-direction:column;
            box-shadow:3px 0 15px rgba(0,0,0,0.2);
            position:fixed; top:0; bottom:0; left:0; z-index:200;
        }
        .sidebar h2 { margin-bottom:30px; font-size:24px; text-align:center; }
        .menu { display:flex; flex-direction:column; gap:12px; }
        .menu a { text-decoration:none; color:#cfd6e1; font-size:16px; padding:12px 15px; border-radius:8px; display:flex; align-items:center; gap:10px; transition:0.25s ease; }
        .menu a:hover { background: rgba(255,255,255,0.12); transform:translateX(5px); color:#fff; }
        .menu a.active { background:#4f7fff; color:white; font-weight:600; }
        .logout-btn { margin-top:auto; background:#d9534f; padding:12px 15px; border-radius:8px; text-align:center; color:white; text-decoration:none; }

        .topbar { position:fixed; top:0; left:250px; right:0; height:70px; background:#fff; display:flex; align-items:center; justify-content:space-between; padding:0 25px; box-shadow:0 2px 12px rgba(0,0,0,0.1); z-index:150; }
        .main { margin-left:250px; margin-top:70px; padding:25px; width:calc(100% - 250px); overflow-y:auto; }
        thead { background:#14213d; color:white; }
        img { border-radius:5px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🥞 𝓕𝓸𝓸𝓭𝓲𝓮𝓯𝔂</h2>
    <div class="menu">
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="orders.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="admin_products.php" class="active"><i class="fa-solid fa-box"></i> Products</a>
        <a href="sales.php"><i class="fa-solid fa-chart-bar"></i> Sales</a>
        <a href="users.php"><i class="fa-solid fa-users"></i> Users</a>
    </div>
    <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="topbar">
    <h4>Manage Products</h4>
    <div class="profile"><span style="font-weight:bold;">Hello, <?= $_SESSION['admin_username'] ?></span></div>
</div>

<div class="main">
   

   <div class="d-flex align-items-center mb-3">
    <!-- Filter by Category -->
    
    <select id="categoryFilter" class="form-select w-auto d-inline-block me-3">
        <option value="All">All</option>
        <?php foreach($categories as $cat): ?>
            <option value="<?= $cat ?>"><?= $cat ?></option>
        <?php endforeach; ?>
    </select>

    <!-- Search Bar -->
    <input type="text" id="searchInput" class="form-control w-auto d-inline-block me-3" placeholder="Search product...">

    <!-- Add Product Button pushed to the right -->
    <button class="btn btn-primary ms-auto" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fa-solid fa-plus"></i> Add Product
    </button>
</div>





    

    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white shadow-sm w-100" id="productTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Price (₱)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = $products->fetch_assoc()): ?>
                <tr data-category="<?= $p['category'] ?>">
                    <td><?= $p['id'] ?></td>
                    <td><img src="<?= $p['image_url'] ?>" width="60"></td>
                    <td><?= $p['name'] ?></td>
                    <td><?= $p['description'] ?></td>
                    <td><?= $p['category'] ?></td>
                    <td>₱<?= number_format($p['price'],2) ?></td>
                    <td>

                            <button class="btn btn-sm btn-info viewBtn"
                                    data-name="<?= htmlspecialchars($p['name'],ENT_QUOTES) ?>"
                                    data-description="<?= htmlspecialchars($p['description'],ENT_QUOTES) ?>"
                                    data-category="<?= $p['category'] ?>"
                                    data-price="<?= $p['price'] ?>"
                                    data-image="<?= $p['image_url'] ?>"
                                    data-bs-toggle="modal" data-bs-target="#viewModal">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-primary editBtn" 
                                data-id="<?= $p['id'] ?>" 
                                data-name="<?= htmlspecialchars($p['name'],ENT_QUOTES) ?>" 
                                data-description="<?= htmlspecialchars($p['description'],ENT_QUOTES) ?>" 
                                data-category="<?= $p['category'] ?>" 
                                data-price="<?= $p['price'] ?>" 
                                data-image="<?= $p['image_url'] ?>"
                                data-bs-toggle="modal" data-bs-target="#editModal">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                       
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>


<!-- View Product Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewName">Product Name</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="viewImage" src="" alt="Product Image" class="img-fluid mb-3" style="max-height:200px;">
                <p id="viewDescription">Product Description</p>
                <p><strong>Category:</strong> <span id="viewCategory"></span></p>
                <p><strong>Price:</strong> ₱<span id="viewPrice"></span></p>
            </div>
        </div>
    </div>
</div>


<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content shadow" method="POST" action="product_create.php">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fa-solid fa-plus"></i> Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label>Name</label>
                <input type="text" name="name" class="form-control mb-3" required>
                <label>Description</label>
                <textarea name="description" class="form-control mb-3"></textarea>
                <label>Category</label>
                <select name="category" class="form-control mb-3" required>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat ?>"><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
                <label>Price</label>
                <input type="number" step="0.01" name="price" class="form-control mb-3" required>
                <label>Image URL</label>
                <input type="text" name="image_url" class="form-control mb-3" placeholder="https://example.com/image.jpg" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content shadow" method="POST" action="product_update.php">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title"><i class="fa-solid fa-pen"></i> Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="editId">
                <label>Name</label>
                <input type="text" name="name" class="form-control mb-2" id="editName" required>
                <label>Description</label>
                <textarea name="description" class="form-control mb-2" id="editDescription"></textarea>
                <label>Category</label>
                <select name="category" class="form-control mb-2" id="editCategory" required>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat ?>"><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
                <label>Price</label>
                <input type="number" name="price" step="0.01" class="form-control mb-2" id="editPrice" required>
                <label>Image URL</label>
                <input type="text" name="image_url" class="form-control mb-3" id="editImage" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Filter products by category
    document.getElementById('categoryFilter').addEventListener('change', function() {
        const selected = this.value;
        const rows = document.querySelectorAll('#productTable tbody tr');
        rows.forEach(row => {
            row.style.display = (selected === 'All' || row.dataset.category === selected) ? '' : 'none';
        });
    });

    // Fill edit modal dynamically
    const editButtons = document.querySelectorAll('.editBtn');
    editButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('editId').value = btn.dataset.id;
            document.getElementById('editName').value = btn.dataset.name;
            document.getElementById('editDescription').value = btn.dataset.description;
            document.getElementById('editCategory').value = btn.dataset.category;
            document.getElementById('editPrice').value = btn.dataset.price;
            document.getElementById('editImage').value = btn.dataset.image;
        });
    });
</script>



<script>
    // Simple client-side search
    const searchInput = document.getElementById('searchInput');
    const productTable = document.getElementById('productTable').getElementsByTagName('tbody')[0];

    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        Array.from(productTable.rows).forEach(row => {
            const name = row.cells[2].textContent.toLowerCase();
            const description = row.cells[3].textContent.toLowerCase();
            row.style.display = (name.includes(filter) || description.includes(filter)) ? '' : 'none';
        });
    });

    // Category filter
    const categoryFilter = document.getElementById('categoryFilter');
    categoryFilter.addEventListener('change', function() {
        const category = this.value;
        Array.from(productTable.rows).forEach(row => {
            if (category === "All" || row.dataset.category === category) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewButtons = document.querySelectorAll('.viewBtn');

    viewButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('viewName').textContent = btn.dataset.name;
            document.getElementById('viewDescription').textContent = btn.dataset.description;
            document.getElementById('viewCategory').textContent = btn.dataset.category;
            document.getElementById('viewPrice').textContent = parseFloat(btn.dataset.price).toFixed(2);
            document.getElementById('viewImage').src = btn.dataset.image;
        });
    });
});
</script>


</body>
</html>
