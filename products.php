<?php
require __DIR__.'/inc/header.php';
require __DIR__.'/inc/db.php';

if (empty($_SESSION['user_id'])) { header('Location: /login.php'); exit; }

$category = $_GET['category'] ?? '';
if (!$category) { header('Location: /menu.php'); exit; }

$db = get_db_connection();
$products = get_products_by_category($db, $category);
?>

<div class="header">
  <div class="brand"><?php echo htmlspecialchars($category); ?></div>
  <p class="subtitle">Discover our picks in <?php echo htmlspecialchars($category); ?>.</p>
</div>

<div class="grid products">
  <?php foreach ($products as $p): ?>
    <div class="product-card">
      <img src="<?php echo htmlspecialchars($p['image_url'] ?: '/assets/img/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" />
      <div class="content">
        <div class="title"><?php echo htmlspecialchars($p['name']); ?></div>
        <div class="desc"><?php echo htmlspecialchars($p['description']); ?></div>
        <div class="price">$<?php echo number_format((float)$p['price'], 2); ?></div>
        <a class="btn mt-2" href="/order.php?id=<?php echo (int)$p['id']; ?>">Order Now</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="actions mt-4" style="justify-content:space-between;">
  <a class="btn secondary" href="/menu.php">Back to Menu</a>
  <a class="btn" href="/cart.php">View Cart</a>
</div>

<?php include __DIR__.'/inc/footer.php'; ?>
