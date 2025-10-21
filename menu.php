<?php
require __DIR__.'/inc/header.php';
require __DIR__.'/inc/db.php';

if (empty($_SESSION['user_id'])) { header('Location: /login.php'); exit; }

$db = get_db_connection();
$categories = get_categories($db);
?>

<div class="card" style="margin-top:1rem;">
  <div class="header">
    <div class="brand">Browse Categories</div>
    <p class="subtitle">Hello <?php echo htmlspecialchars($_SESSION['username']); ?>, what would you like to shop today?</p>
  </div>
  <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
    <?php foreach ($categories as $cat): ?>
      <a class="btn ghost" href="/products.php?category=<?php echo urlencode($cat); ?>" style="justify-content:center; padding:1.25rem; font-size:1.05rem;">
        <?php echo htmlspecialchars($cat); ?>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="actions mt-4" style="justify-content:space-between;">
    <a class="btn secondary" href="/cart.php">View Cart</a>
    <a class="btn" href="/logout.php">Logout</a>
  </div>
</div>

<?php include __DIR__.'/inc/footer.php'; ?>
