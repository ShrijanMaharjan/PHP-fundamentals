<nav>
  <a href="index.php">Home</a>
  <a href="categories.php">Categories</a>
  <a href="products.php">Products</a>
  <a href="cart.php">Cart (<?= count($_SESSION['cart'] ?? []) ?>)</a>
  <a href="wishlist.php">Wishlist (<?= count($_SESSION['wishlist'] ?? []) ?>)</a>
  <a href="checkout.php">Checkout</a>
</nav>
<hr>