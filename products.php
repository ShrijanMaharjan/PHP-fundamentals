<?php
session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$categories = $_SESSION['categories'] ?? [];
?>
<?php include "navbar.php"; ?>
<link rel="stylesheet" href="style.css">

<h2>Products</h2>
<?php foreach ($categories as $c): ?>
  <h3><?= $c['name'] ?></h3>
  <ul>
    <?php foreach ($c['products'] as $p): ?>
      <li>
        <?= $p['name'] ?> - NPR <?= $p['price'] ?>
        <a href="cart.php?add=<?= $p['id'] ?> ">Add to Cart</a>
        <a href="wishlist.php?add=<?= $p['id'] ?>">Add to Wishlist</a>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endforeach; ?>