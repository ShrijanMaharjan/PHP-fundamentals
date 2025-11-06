<?php
session_start();
$_SESSION['cart'] = []; // clear cart after payment
?>
<?php include "navbar.php"; ?>
<h2>Payment Successful!</h2>
<p>Thank you for your purchase!</p>
<a href="index.php">Back to Home</a>