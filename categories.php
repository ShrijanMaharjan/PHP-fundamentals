<?php
session_start();
if (!isset($_SESSION['categories'])) $_SESSION['categories'] = [];
if (!isset($_SESSION['products'])) $_SESSION['products'] = [];

$categories = &$_SESSION['categories'];
$products = &$_SESSION['products'];

// Add Category
if (isset($_POST['add_category'])) {
  $id = count($categories) + 1;
  $categories[$id] = ['id' => $id, 'name' => $_POST['cat_name'], 'products' => []];
}

// Add Product
if (isset($_POST['add_product'])) {
  $cid = $_POST['category_id'];
  $id = count($products) + 1;
  $product = ['id' => $id, 'name' => $_POST['prod_name'], 'price' => $_POST['prod_price']];
  $products[$id] = $product;
  $categories[$cid]['products'][] = $product;
}
?>
<?php include "navbar.php"; ?>
<link rel="stylesheet" href="style.css">

<h2>Add Category</h2>
<form method="POST">
  <input type="text" name="cat_name" placeholder="Category Name" required>
  <button name="add_category">Add Category</button>
</form>

<h2>Add Product</h2>
<form method="POST">
  <select name="category_id" required>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
    <?php endforeach; ?>
  </select>
  <input type="text" name="prod_name" placeholder="Product Name" required>
  <input type="number" name="prod_price" placeholder="Price" required>
  <button name="add_product">Add Product</button>
</form>

<h2>Categories & Products</h2>
<?php foreach ($categories as $c): ?>
  <h3><?= $c['name'] ?></h3>
  <ul>
    <?php foreach ($c['products'] as $p): ?>
      <li><?= $p['name'] ?> - NPR <?= $p['price'] ?></li>
    <?php endforeach; ?>
  </ul>
<?php endforeach; ?>