<?php
session_start();
if(!isset($_SESSION['user_name'])){
    header("Location: ../index.html"); 

    exit;
}
$userName = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Foodiefy Premium Dashboard</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" type="text/css" href="css/index.css">

<style>
/* ---------------- SIDEBAR (ICON ONLY) ---------------- */


#main-content {margin-left: 70px; transition: margin-left .3s;}
#sidebar:hover + #main-content {margin-left: 220px;}
header {position: sticky; top: 0; z-index: 900; padding: 20px; background: #f4a261; color: white;}

#cartToggle {position: fixed; bottom: 30px; right: 30px; z-index: 1001; border: none; background: #ffc857; color: #222; border-radius: 50%; width: 60px; height: 60px; font-size: 22px;}
.cart-badge {position: absolute; top: -5px; right: -5px; background: red; color: white; border-radius: 50%; padding: 2px 6px; font-size: 12px;}
.cart-sidebar {position: fixed; top: 0; right: -350px; width: 350px; height: 100%; background: white; box-shadow: -2px 0 10px rgba(0,0,0,0.2); transition: right 0.3s; z-index: 1002; display: flex; flex-direction: column; padding: 15px;}
.cart-sidebar.show {right: 0;}
.cart-header {display: flex; justify-content: space-between; align-items: center;}
.cart-item {display: flex; justify-content: space-between; align-items: center; padding: 5px 0; border-bottom: 1px solid #eee;}
.quantity-btn {background: #ffc857; border: none; padding: 2px 6px; border-radius: 3px;}
.toast-container {position: fixed; top: 20px; right: 20px; z-index: 2000;}
</style>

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

<header>
  <h1>🥞 𝓕𝓸𝓸𝓭𝓲𝓮𝓯𝔂</h1>
</header>

<div id="main-content">
  <div class="text-center py-5 bg-light" style="background: #f4a261; color: white; padding: 50px;">
    <h1 class="fw-bold text-warning">Delectable in Every Bite</h1>
    <p class="text-muted">𝐹𝓁𝓊𝒻𝒻𝓎 𝓅𝒶𝓃𝒸𝒶𝓀𝑒𝓈, cozy sides, and delightful drinks!</p>
  </div>

  <!-- Cart toggle button -->
  <button id="cartToggle">
    <i class="fas fa-shopping-cart"></i>
    <span class="cart-badge" id="cartCount">0</span>
  </button>

  <!-- Cart Sidebar -->
  <div class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
      <h5><i class="fas fa-shopping-cart me-2"></i>Your Cart</h5>
      <button class="btn btn-sm btn-outline-danger" id="closeCart"><i class="fas fa-times"></i></button>
    </div>
    <div id="cartItems">
      <div class="cart-empty">
        <i class="fas fa-shopping-cart"></i>
        <p>Your cart is empty</p>
      </div>
    </div>

    <div id="cartSummary" style="display: none;">
      <hr>
      <div class="d-flex justify-content-between mb-2">
        <span>Subtotal:</span>
        <span>₱<span id="cartSubtotal">0</span></span>
      </div>
      <div class="d-flex justify-content-between mb-3">
        <span>Tax (10%):</span>
        <span>₱<span id="cartTax">0</span></span>
      </div>
      <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
        <span>Total:</span>
        <span>₱<span id="cartTotal">0</span></span>
      </div>
      <button class="btn btn-warning w-100 py-2 fw-bold" id="checkoutBtn">
        <i class="fas fa-credit-card me-2"></i>Checkout
      </button>
    </div>
  </div>

  <div class="toast-container"></div>

  <!-- Menu Section -->
  <section id="menu" class="container">
    <div class="row" id="menuItems"></div>
  </section>

  <footer class="text-center">
    <div class="container">
      <p>&copy; 2025 <i class="fas fa-pancakes"></i> Foodiefy Premium</p>
    </div>
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const menuContainer = document.getElementById("menuItems");
const cartSidebar = document.getElementById("cartSidebar");
const cartToggle = document.getElementById("cartToggle");
const closeCart = document.getElementById("closeCart");
const cartItemsEl = document.getElementById("cartItems");
const cartSummaryEl = document.getElementById("cartSummary");
const cartTotalEl = document.getElementById("cartTotal");
const cartSubtotalEl = document.getElementById("cartSubtotal");
const cartTaxEl = document.getElementById("cartTax");
const cartCountEl = document.getElementById("cartCount");
const checkoutBtn = document.getElementById("checkoutBtn");

// Load cart from localStorage if exists
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function renderCart() {
  cartItemsEl.innerHTML = "";
  if(cart.length===0){
    cartItemsEl.innerHTML = `<div class="cart-empty"><i class="fas fa-shopping-cart"></i><p>Your cart is empty</p></div>`;
    cartSummaryEl.style.display = "none";
    cartCountEl.textContent = "0";
    return;
  }
  cartSummaryEl.style.display = "block";

  let subtotal=0, totalItems=0;
  cart.forEach((item,index)=>{
    const itemTotal=item.price*item.qty;
    subtotal+=itemTotal;
    totalItems+=item.qty;
    const div=document.createElement("div");
    div.classList.add("cart-item");
    div.innerHTML = `
      <div class="cart-item-info">
        <h6 class="mb-1">${item.name}</h6>
        <p class="small text-muted mb-0">₱${item.price}</p>
      </div>
      <div class="cart-item-controls">
        <button class="quantity-btn decrease-btn"><i class="fas fa-minus"></i></button>
        <span class="mx-2 fw-bold">${item.qty}</span>
        <button class="quantity-btn increase-btn"><i class="fas fa-plus"></i></button>
        <button class="btn btn-sm btn-outline-danger ms-2 remove-btn"><i class="fas fa-trash"></i></button>
      </div>
    `;
    div.querySelector(".decrease-btn").addEventListener("click",()=>{if(item.qty>1)item.qty--; else cart.splice(index,1); renderCart();});
    div.querySelector(".increase-btn").addEventListener("click",()=>{item.qty++; renderCart();});
    div.querySelector(".remove-btn").addEventListener("click",()=>{cart.splice(index,1); renderCart();});
    cartItemsEl.appendChild(div);
  });
  const tax=subtotal*0.1;
  const total=subtotal+tax;
  cartSubtotalEl.textContent=subtotal.toFixed(2);
  cartTaxEl.textContent=tax.toFixed(2);
  cartTotalEl.textContent=total.toFixed(2);
  cartCountEl.textContent=totalItems;
}

// Cart functions
function addToCart(item) {
  const existing = cart.find(i => i.name === item.name);
  if (existing) existing.qty++;
  else cart.push({...item, qty:1});
  renderCart();
  cartSidebar.classList.add("show");
}

// Fetch menu items
fetch('getProducts.php')
  .then(res => res.json())
  .then(menuData => {
    const categories = {};
    menuData.forEach(item => {
      if (!categories[item.category]) categories[item.category] = [];
      categories[item.category].push(item);
    });
    for (const [categoryName, items] of Object.entries(categories)) {
      const categoryHeader = document.createElement("h3");
      categoryHeader.className = "text-warning mb-4 mt-5";
      categoryHeader.textContent = categoryName;
      menuContainer.appendChild(categoryHeader);

      const row = document.createElement("div");
      row.className = "row";

      items.forEach(item => {
        const card = document.createElement("div");
        card.classList.add("col-md-6", "col-lg-4", "menu-card");
        card.innerHTML = `
          <div class="card h-100 shadow-sm">
            <div class="overflow-hidden">
              <img src="${item.image_url}" class="card-img-top menu-img" alt="${item.name}">
            </div>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">${item.name}</h5>
              <p class="card-text flex-grow-1">${item.description}</p>
              <div class="d-flex justify-content-between align-items-center mt-auto">
                <span class="price">₱${item.price}</span>
                <button class="btn btn-warning add-to-cart">
                  <i class="fas fa-cart-plus me-1"></i>Add to Cart
                </button>
              </div>
            </div>
          </div>
        `;
        card.querySelector(".add-to-cart").addEventListener("click", () => addToCart(item));
        row.appendChild(card);
      });

      menuContainer.appendChild(row);
    }
  });

// Event listeners
cartToggle.addEventListener("click",()=>cartSidebar.classList.toggle("show"));
closeCart.addEventListener("click",()=>cartSidebar.classList.remove("show"));
document.getElementById("logoutBtn").addEventListener("click",()=>{window.location.href='auth/logout.php';});

// Checkout button
checkoutBtn.addEventListener("click", () => {
    if(cart.length === 0){
        alert("Your cart is empty!");
        return;
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    window.location.href = 'checkout.php';
});

// Initial render
renderCart();
</script>

</body>
</html>
