<?php
$conn = new mysqli("localhost", "root", "", "foodiefy");

$id = $_GET["id"];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
<h2>Edit Product</h2>

<form method="POST" action="product_update.php" class="bg-white p-4 shadow rounded">

<input type="hidden" name="id" value="<?= $product['id'] ?>">

<label>Name</label>
<input type="text" name="name" class="form-control mb-2" value="<?= $product['name'] ?>" required>

<label>Description</label>
<textarea name="description" class="form-control mb-2"><?= $product['description'] ?></textarea>

<label>Category</label>
<select name="category" class="form-control mb-2" required>
    <option value="Pancake" <?= $product['category']=="Pancake"?"selected":"" ?>>Pancake</option>
    <option value="Side" <?= $product['category']=="Side"?"selected":"" ?>>Side</option>
    <option value="Drink" <?= $product['category']=="Drink"?"selected":"" ?>>Drink</option>
</select>

<label>Price</label>
<input type="number" name="price" step="0.01" class="form-control mb-2" value="<?= $product['price'] ?>" required>

<label>Image URL</label>
<input type="text" name="image_url" class="form-control mb-3"
       value="<?= $product['image_url'] ?>"
       placeholder="https://example.com/image.jpg">

<button type="submit" class="btn btn-warning">Update</button>

</form>
</div>

</body>
</html>
