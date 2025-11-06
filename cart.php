<?php
session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$cart = &$_SESSION['cart'];
$products = $_SESSION['products'] ?? [];

// Add product to cart
if (isset($_GET['add'])) {
  $pid = $_GET['add'];
  if (isset($products[$pid])) {
    if (isset($cart[$pid])) $cart[$pid]['qty']++;
    else $cart[$pid] = ['product' => $products[$pid], 'qty' => 1];
  }
}

// Remove product
if (isset($_GET['remove'])) {
  $pid = $_GET['remove'];
  unset($cart[$pid]);
}
?>
<?php include "navbar.php"; ?>
<link rel="stylesheet" href="style.css">

<h2>Cart</h2>
<?php if ($cart): ?>
  <ul>
    <?php foreach ($cart as $c): ?>
      <li>
        <?= $c['product']['name'] ?> - NPR <?= $c['product']['price'] ?> x <?= $c['qty'] ?>
        <a href="cart.php?remove=<?= $c['product']['id'] ?>">Remove</a>
      </li>
    <?php endforeach; ?>
  </ul>
  <a href="checkout.php">Checkout</a>
<?php else: ?>
  <p>Cart is empty.</p>
<?php endif; ?>