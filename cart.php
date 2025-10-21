<?php
require __DIR__.'/inc/header.php';
require __DIR__.'/inc/db.php';

if (empty($_SESSION['user_id'])) { header('Location: /login.php'); exit; }

$db = get_db_connection();
$items = get_cart_items($db, (int)$_SESSION['user_id']);
$grand = 0.0;
foreach ($items as $it) { $grand += $it['price'] * $it['quantity']; }

$success = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_now'])) {
  if (place_order($db, (int)$_SESSION['user_id'])) {
    header('Location: /thankyou.php');
    exit;
  } else {
    $error = 'Unable to process payment. Please try again.';
  }
}
?>

<div class="headerbar">
  <div class="brand">Your Cart</div>
  <div class="greeting"><span class="badge">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span></div>
</div>

<?php if ($error): ?><div class="alert error mb-4"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert success mb-4"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

<div class="card">
  <?php if (empty($items)): ?>
    <p class="subtitle">Your cart is empty.</p>
    <div class="actions mt-4">
      <a class="btn" href="/menu.php">Back to Menu</a>
    </div>
  <?php else: ?>
    <div style="overflow-x:auto;">
      <table class="table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?php echo htmlspecialchars($it['name']); ?></td>
              <td><?php echo (int)$it['quantity']; ?></td>
              <td>$<?php echo number_format((float)$it['price'], 2); ?></td>
              <td>$<?php echo number_format((float)$it['price'] * (int)$it['quantity'], 2); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="3" style="text-align:right;">Grand Total</th>
            <th>$<?php echo number_format($grand, 2); ?></th>
          </tr>
        </tfoot>
      </table>
    </div>
    <form method="post" class="actions mt-4" style="justify-content:space-between;">
      <a class="btn secondary" href="/menu.php">Back to Menu</a>
      <button class="btn" name="pay_now" value="1" type="submit">Pay Now</button>
    </form>
  <?php endif; ?>
</div>

<?php include __DIR__.'/inc/footer.php'; ?>
