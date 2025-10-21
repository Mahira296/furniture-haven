<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ShopMate</title>
  <link rel="stylesheet" href="/assets/css/styles.css" />
</head>
<body>
<div class="container">
  <div class="headerbar">
    <div class="brand">ShopMate</div>
    <div class="greeting">
      <?php if (!empty($_SESSION['username'])): ?>
        <span class="badge">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
      <?php endif; ?>
    </div>
  </div>
