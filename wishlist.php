<?php
session_start();
if (!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];
$wishlist = &$_SESSION['wishlist'];
$products = $_SESSION['products'] ?? [];

// Add product to wishlist
if (isset($_GET['add'])) {
  $pid = $_GET['add'];
  if (isset($products[$pid])) $wishlist[$pid] = $products[$pid];
}

// Remove product
if (isset($_GET['remove'])) unset($wishlist[$_GET['remove']]);
?>
<?php include "navbar.php"; ?>
<link rel="stylesheet" href="style.css">

<h2>Wishlist</h2>
<?php if ($wishlist): ?>
  <ul>
    <?php foreach ($wishlist as $p): ?>
      <li><?= $p['name'] ?> - NPR <?= $p['price'] ?>
        <a href="wishlist.php?remove=<?= $p['id'] ?>">Remove</a>
      </li>
    <?php endforeach; ?>
  </ul>
<?php else: ?>
  <p>Wishlist is empty.</p>
<?php endif; ?>