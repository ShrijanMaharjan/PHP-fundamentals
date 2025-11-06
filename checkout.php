<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$cart_total = 0;
foreach ($cart as $c) $cart_total += $c['product']['price'] * $c['qty'];

// Khalti Public Key
$khaltiPublicKey = "9801010101"; // replace with your test public key
?>
<?php include "navbar.php"; ?>
<link rel="stylesheet" href="style.css">

<h2>Checkout</h2>
<h3>Total: NPR <?= $cart_total ?></h3>

<?php if ($cart_total > 0): ?>
  <button id="khalti-checkout">Pay with Khalti</button>

  <script src="https://khalti.com/static/khalti-checkout.js"></script>
  <script>
    var config = {
      "publicKey": "<?= $khaltiPublicKey ?>",
      "productIdentity": "order-<?= time() ?>",
      "productName": "Shopping Cart Checkout",
      "productUrl": window.location.href,
      "eventHandler": {
        onSuccess(payload) {
          alert("Payment Success! Token: " + payload.token);
          window.location.href = "checkout_success.php";
        },
        onError(error) {
          alert("Payment Failed");
          console.log(error);
        },
        onClose() {
          console.log("Widget closed");
        }
      },
      "paymentPreference": ["KHALTI", "EBANKING", "MOBILE_BANKING", "CONNECT_IPS"]
    };
    var checkout = new KhaltiCheckout(config);
    document.getElementById("khalti-checkout").onclick = function() {
      checkout.show({
        amount: <?= ($cart_total * 100) ?>
      }); // amount in paisa
    }
  </script>

<?php else: ?>
  <p>Cart is empty.</p>
<?php endif; ?>