<?php
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';

/**
 * DEMO / MOCK AUTH
 * This does not check the DB yet — it just logs you in as the chosen role so
 * you can click through the rest of the system. Wire this up to `users` in
 * MySQL later: look up the username, verify with password_verify(), then set
 * the same $_SESSION keys below.
 */
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['user_name'] = $_POST['username'] ?: 'Juan Dela Cruz';
    $_SESSION['user_role'] = 'resident';
    header('Location: resident/dashboard.php');
    exit;
}
?>
<div class="flex items-center justify-center" style="min-height:100vh;background:var(--paper);padding:16px">
  <div class="card p-6" style="width:100%;max-width:26rem">
    <div class="text-center mb-4">
      <div class="flex justify-center mb-2">
        <div class="rounded-full flex items-center justify-center shrink-0" style="width:56px;height:56px;background:var(--grad-green)">
          <i data-lucide="building-2" style="width:28px;height:28px;color:#fff"></i>
        </div>
      </div>
      <h3 class="font-extrabold text-lg font-display" style="color:var(--ink)">Welcome Back!</h3>
      <p class="text-xs" style="color:var(--sub)">Login to your account</p>
    </div>

    <?php if ($error): ?><p class="text-sm mb-3" style="color:var(--red)"><?= e($error) ?></p><?php endif; ?>

    <form method="post">
      <?= field('Username', '<input class="field-input" name="username" placeholder="Enter username" />') ?>
      <?= field('Password', '<input type="password" class="field-input" name="password" placeholder="Enter password" />') ?>
      <button type="submit" class="btn-primary full">Login</button>
    </form>

    <p class="text-xs mt-3 text-center" style="color:var(--sub)">
      Don't have an account? <a href="register.php" class="font-semibold" style="color:var(--green)">Register here</a>
    </p>
    <form method="post" action="login-staff.php" class="mt-4">
      <button type="submit" class="text-xs w-full text-center underline" style="color:var(--sub)">Log in as Barangay Official / Staff</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
