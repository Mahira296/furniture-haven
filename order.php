<?php
require __DIR__.'/inc/header.php';
require __DIR__.'/inc/db.php';

if (empty($_SESSION['user_id'])) { header('Location: /login.php'); exit; }

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$product_id) { header('Location: /menu.php'); exit; }

$db = get_db_connection();
$product = get_product_by_id($db, $product_id);
if (!$product) { header('Location: /menu.php'); exit; }

$error = null; $success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $qty = (int)($_POST['quantity'] ?? 0);
  if ($qty <= 0) {
    $error = 'Quantity must be a positive number.';
  } elseif ($qty > (int)$product['stock']) {
    $error = 'Quantity exceeds available stock.';
  } else {
    if (add_to_cart($db, (int)$_SESSION['user_id'], $product_id, $qty)) {
      $success = 'Product added to cart successfully.';
    } else {
      $error = 'Could not add to cart. Please try again.';
    }
  }
  // Refresh product to reflect potential stock changes (not decremented until checkout in this design)
  $product = get_product_by_id($db, $product_id);
}
?>

<div class="card" style="margin-top:1rem;">
  <div class="header">
    <div class="brand">Order: <?php echo htmlspecialchars($product['name']); ?></div>
    <p class="subtitle">Select quantity and add to cart.</p>
  </div>

  <?php if ($error): ?><div class="alert error mb-4"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert success mb-4"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

  <div class="grid" style="grid-template-columns: 1.2fr .8fr; align-items:center; gap:2rem;">
    <img style="width:100%; border-radius:14px; border:1px solid #e2e8f0;" src="<?php echo htmlspecialchars($product['image_url'] ?: '/assets/img/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" />
    <div>
      <h2 style="margin:0 0 .5rem 0;">$<?php echo number_format((float)$product['price'], 2); ?></h2>
      <p class="subtitle" style="margin:0 0 1rem 0;">Stock available: <?php echo (int)$product['stock']; ?></p>
      <p style="margin:0 0 1rem 0;"><?php echo htmlspecialchars($product['description']); ?></p>
      <form method="post" class="form">
        <div class="form-row">
          <label class="label" for="quantity">Quantity</label>
          <input class="input" type="number" id="quantity" name="quantity" min="1" max="<?php echo (int)$product['stock']; ?>" value="1" required />
        </div>
        <div class="actions" style="justify-content:space-between;">
          <button class="btn" type="submit">Add to Cart</button>
          <a class="btn secondary" href="/cart.php">View Cart</a>
        </div>
      </form>
    </div>
  </div>

  <div class="actions mt-4" style="justify-content:flex-end;">
    <a class="btn ghost" href="/products.php?category=<?php echo urlencode($product['category']); ?>">Back to Products</a>
  </div>
</div>

<?php include __DIR__.'/inc/footer.php'; ?>
