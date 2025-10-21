<?php
require __DIR__.'/inc/header.php';
if (empty($_SESSION['user_id'])) { header('Location: /login.php'); exit; }
?>

<div class="center">
  <div class="card" style="text-align:center; max-width:640px;">
    <div class="header">
      <div class="brand">Thank You!</div>
      <p class="subtitle">Your payment has been successfully processed.</p>
    </div>
    <p>Thank you for your purchase, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
    <div class="actions mt-4" style="justify-content:center;">
      <a class="btn" href="/menu.php">Return to Menu</a>
      <a class="btn secondary" href="/logout.php">Logout</a>
    </div>
  </div>
</div>

<?php include __DIR__.'/inc/footer.php'; ?>
