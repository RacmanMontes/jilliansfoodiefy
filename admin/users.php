<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: lightgoldenrodyellow;
            display: flex;
            min-height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #f4a261, burlywood);
            padding: 25px 20px;
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 3px 0 15px rgba(0,0,0,0.2);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 200;
        }

        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 24px;
            text-align: center;
            font-weight: 600;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .menu a {
            text-decoration: none;
            color: #cfd6e1;
            font-size: 16px;
            padding: 12px 15px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.25s ease;
        }

        .menu a:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(5px);
            color: #ffffff;
        }

        .menu a.active {
            background: #4f7fff;
            color: white;
            font-weight: 600;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.2);
        }

        .logout-btn {
            margin-top: auto;
            background: #d9534f;
            padding: 12px 15px;
            border-radius: 8px;
            text-align: center;
            color: white;
            text-decoration: none;
            transition: 0.25s;
        }

        .logout-btn:hover {
            background: #c9302c;
        }

        .topbar {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            height: 70px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            z-index: 150;
            border-bottom: 1px solid #e3e6ec;
        }

        .left-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .main {
            margin-left: 250px;
            padding: 40px;
            padding-top: 100px; 
            width: calc(100% - 250px);
            height: calc(100vh - 70px);
            overflow-y: auto;
        }

        .main h2 {
            font-weight: 600;
            color: #222;
        }

        table {
            width: 100% !important;
        }

        .table-dark th {
            background: #1f2b44 !important;
        }

        .modal-content {
            border-radius: 12px;
        }

        .modal-header {
            background: #1f2b44;
            color: #fff;
            border-radius: 12px 12px 0 0;
        }
        .notif {
            font-size: 21px;
            cursor: pointer;
            color: #333;
            transition: 0.25s;

        }

        .notif:hover {
            color: #4f7fff;
        }
        .top-right {
    display: flex;
    align-items: center;
    gap: 15px;
}


    </style>
</head>

<body>
<div class="sidebar">
    <h2>🥞 𝓕𝓸𝓸𝓭𝓲𝓮𝓯𝔂</h2>

    <div class="menu">
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="orders.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        <a href="admin_products.php"><i class="fa-solid fa-box"></i> Products</a>
        <a href="sales.php"><i class="fa-solid fa-chart-bar"></i> Sales</a>
        <a href="users.php" class="active"><i class="fa-solid fa-users"></i> Users</a>
    </div>

    <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="topbar">
    <div class="left-section">
       
           <h2>Dashboard</h2>
    </div>

    <div class="top-right">
        <i class="fa-regular fa-bell notif"></i>

        <div class="profile">
         <span style="font-weight:bold;"> Hello, <?php echo $_SESSION['admin_username']; ?></span>
            
        </div>
    </div>
</div>

<div class="main">

    <div class="d-flex mb-3 align-items-center">
    <input type="text" id="userSearchInput" class="form-control w-auto me-3" placeholder="Search users...">
    <button class="btn btn-primary ms-auto" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fa-solid fa-user-plus"></i> Add User
    </button>
</div>


    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Date Created</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>
                <tbody id="userList"></tbody>
            </table>
        </div>
    </div>
</div>


<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="create_user.php" method="POST" class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <label>Username</label>
        <input type="text" name="username" class="form-control mb-2" required>

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-2" required>

        <label>Password</label>
        <input type="password" name="password" class="form-control mb-2" required>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-primary">Save</button>
      </div>

    </form>
  </div>
</div>


<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="update_user.php" method="POST" class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <input type="hidden" name="id" id="edit_id">

        <label>Username</label>
        <input type="text" name="username" id="edit_username" class="form-control mb-2" required>

        <label>Email</label>
        <input type="email" name="email" id="edit_email" class="form-control mb-2" required>

        <label>New Password (optional)</label>
        <input type="password" name="password" class="form-control mb-2">

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-success">Update</button>
      </div>

    </form>
  </div>
</div>


<div class="modal fade" id="viewUserModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="viewUsername">Username</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Email:</strong> <span id="viewEmail"></span></p>
        <p><strong>Date Created:</strong> <span id="viewCreated"></span></p>
      </div>
    </div>
  </div>
</div>


<script>
function loadUsers() {
    fetch("get_users.php")
    .then(res => res.json())
    .then(data => {
        let tbody = document.getElementById("userList");
        tbody.innerHTML = "";

                data.forEach(u => {
            tbody.innerHTML += `
                <tr>
                    <td>${u.id}</td>
                    <td>${u.username}</td>
                    <td>${u.email}</td>
                    <td>${u.created_at}</td>
                    <td>
                        <button class="btn btn-sm btn-info" 
                            onclick="viewUser('${u.username}', '${u.email}', '${u.created_at}')">
                            View
                        </button>
                        <button class="btn btn-sm btn-primary" 
                            onclick="editUser(${u.id}, '${u.username}', '${u.email}')">
                            Edit
                        </button>
                    </td>
                </tr>
            `;
        });

    });
}

function editUser(id, username, email) {
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_username").value = username;
    document.getElementById("edit_email").value = email;

    new bootstrap.Modal(document.getElementById('editModal')).show();
}

loadUsers();


function viewUser(username, email, created_at) {
    document.getElementById('viewUsername').textContent = username;
    document.getElementById('viewEmail').textContent = email;
    document.getElementById('viewCreated').textContent = created_at;

    new bootstrap.Modal(document.getElementById('viewUserModal')).show();
}

// User search
const userSearchInput = document.getElementById('userSearchInput');

userSearchInput.addEventListener('keyup', function() {
    const filter = userSearchInput.value.toLowerCase();
    const rows = document.querySelectorAll('#userList tr');

    rows.forEach(row => {
        const username = row.cells[1].textContent.toLowerCase();
        const email = row.cells[2].textContent.toLowerCase();

        row.style.display = (username.includes(filter) || email.includes(filter)) ? '' : 'none';
    });
});


</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
