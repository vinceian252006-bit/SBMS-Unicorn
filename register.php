<?php
$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';

/* DEMO / MOCK — see note in login.php. Later: INSERT into residents + users. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last  = trim($_POST['last_name'] ?? '');
    $_SESSION['user_name'] = trim("$first $last") ?: 'Juan Dela Cruz';
    $_SESSION['user_role'] = 'resident';
    header('Location: resident/dashboard.php');
    exit;
}
?>
<div class="flex items-center justify-center" style="min-height:100vh;background:var(--paper);padding:16px">
  <div class="card p-6" style="width:100%;max-width:42rem">
    <h3 class="font-extrabold text-lg font-display mb-1" style="color:var(--ink)">Create an Account</h3>
    <p class="text-xs mb-4" style="color:var(--sub)">Fill up the form to register</p>
    <form method="post">
      <div class="grid grid-cols-2" style="gap:12px">
        <?= field('First Name', '<input class="field-input" name="first_name" placeholder="First Name" required />') ?>
        <?= field('Last Name', '<input class="field-input" name="last_name" placeholder="Last Name" required />') ?>
        <?= field('Gender', '<select class="field-input" name="gender"><option>Male</option><option>Female</option><option>Other</option></select>') ?>
        <?= field('Birthdate', '<input type="date" class="field-input" name="birthdate" />') ?>
        <?= field('Contact Number', '<input class="field-input" name="contact" placeholder="09XXXXXXXXX" />') ?>
        <?= field('Address', '<input class="field-input" name="address" placeholder="House No., Street, Purok" />') ?>
        <?= field('Username', '<input class="field-input" name="username" placeholder="Enter username" required />') ?>
        <?= field('Password', '<input type="password" class="field-input" name="password" placeholder="Enter password" required />') ?>
        <?= field('Confirm Password', '<input type="password" class="field-input" name="password_confirm" placeholder="Confirm password" required />') ?>
      </div>
      <button type="submit" class="btn-primary full mt-2">Register</button>
    </form>
    <p class="text-xs mt-3 text-center" style="color:var(--sub)">
      Already have an account? <a href="login.php" class="font-semibold" style="color:var(--green)">Login here</a>
    </p>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
