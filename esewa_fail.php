<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
  <title>Payment Failed</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <?php include "navbar.php"; ?>
  <h1 style="color:red;">Payment Failed</h1>
  <p>Something went wrong. Please try again.</p>
  <a href="checkout.php">Go back to Checkout</a>
</body>

</html>