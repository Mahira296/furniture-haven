<?php
require __DIR__.'/inc/header.php';
require __DIR__.'/inc/db.php';

if (!empty($_SESSION['user_id'])) {
  header('Location: /menu.php');
  exit;
}

$db = get_db_connection();
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');
  if ($username && $password) {
    $user = find_user_by_credentials($db, $username, $password);
    if ($user) {
      $_SESSION['user_id'] = (int)$user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['full_name'] = $user['full_name'];
      header('Location: /menu.php');
      exit;
    } else {
      $error = 'Invalid Username or Password.';
    }
  } else {
    $error = 'Please enter username and password.';
  }
}
?>

<div class="center">
  <div class="card form">
    <div class="header">
      <div class="brand">Welcome back</div>
      <p class="subtitle">Sign in to continue shopping.</p>
    </div>
    <?php if ($error): ?><div class="alert error mb-4"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <form method="post">
      <div class="form-row">
        <label class="label" for="username">Username</label>
        <input class="input" type="text" id="username" name="username" placeholder="yourusername" required />
      </div>
      <div class="form-row">
        <label class="label" for="password">Password</label>
        <input class="input" type="password" id="password" name="password" placeholder="your password" required />
      </div>
      <div class="actions">
        <button class="btn" type="submit">Login</button>
        <a class="btn secondary" href="/signup.php">Don’t have an account? Sign up</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__.'/inc/footer.php'; ?>
