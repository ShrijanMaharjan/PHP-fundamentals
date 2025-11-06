<?php
session_start();
if (!isset($_SESSION['categories'])) $_SESSION['categories'] = [];
if (!isset($_SESSION['products'])) $_SESSION['products'] = [];
?>
<?php include "navbar.php"; ?>
<link rel="stylesheet" href="style.css">

<h1>Welcome to Your E-Commerce Store</h1>

<h2>Categories</h2>
<ul>
  <?php foreach ($_SESSION['categories'] as $cat): ?>
    <li><?= $cat['name'] ?> (<?= count($cat['products'] ?? []) ?> products)</li>
  <?php endforeach; ?>
</ul>