<?php
require __DIR__.'/inc/header.php';
require __DIR__.'/inc/db.php';

$db = get_db_connection();
$success = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $full_name = trim($_POST['full_name'] ?? '');
  $username  = trim($_POST['username'] ?? '');
  $email     = trim($_POST['email'] ?? '');
  $phone     = trim($_POST['phone'] ?? '');
  $password  = trim($_POST['password'] ?? '');

  if ($full_name && $username && $email && $phone && strlen($password) >= 6) {
    // Note: For demo simplicity, password is stored in plain text.
    // For production, ALWAYS hash passwords using password_hash().
    if (create_user($db, $full_name, $username, $email, $phone, $password)) {
      $success = 'Account created successfully. Redirecting to login...';
      echo "<script>setTimeout(()=>location.href='login.php', 1200)</script>";
    } else {
      $error = 'Could not create account. Username may already exist.';
    }
  } else {
    $error = 'Please provide valid details.';
  }
}
?>

<div class="center">
  <div class="card form">
    <div class="header">
      <div class="brand">Create your account</div>
      <p class="subtitle">Join ShopMate and start shopping today.</p>
    </div>

    <?php if ($error): ?><div class="alert error mb-4"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert success mb-4"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form id="signupForm" method="post" novalidate>
      <div class="form-row">
        <label class="label" for="full_name">Full Name</label>
        <input class="input" type="text" id="full_name" name="full_name" placeholder="Jane Doe" required />
      </div>
      <div class="form-row">
        <label class="label" for="username">Username</label>
        <input class="input" type="text" id="username" name="username" placeholder="janedoe" required />
      </div>
      <div class="form-row">
        <label class="label" for="email">Email Address</label>
        <input class="input" type="email" id="email" name="email" placeholder="jane@example.com" required />
      </div>
      <div class="form-row">
        <label class="label" for="phone">Phone Number</label>
        <input class="input" type="tel" id="phone" name="phone" placeholder="10-digit number" required />
      </div>
      <div class="form-row">
        <label class="label" for="password">Password</label>
        <input class="input" type="password" id="password" name="password" placeholder="At least 6 characters" required />
      </div>
      <div class="actions">
        <button class="btn" type="submit">Create account</button>
        <a class="btn secondary" href="login.php">Already have an account?</a>
      </div>
    </form>
  </div>
</div>

<script type="module">
import { attachSignupValidation } from '/assets/js/validation.js';
attachSignupValidation(document.getElementById('signupForm'));
</script>

<?php include __DIR__.'/inc/footer.php'; ?>
