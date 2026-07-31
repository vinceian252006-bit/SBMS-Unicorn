<?php
$pageTitle = 'Announcements';
require __DIR__ . '/includes/header.php';
?>
<div style="min-height:100vh;background:var(--paper)">
  <div class="navbar">
    <a href="index.php" class="flex items-center" style="gap:10px">
      <div class="rounded-full flex items-center justify-center shrink-0" style="width:40px;height:40px;background:var(--grad-green)">
        <i data-lucide="building-2" style="width:20px;height:20px;color:#fff"></i>
      </div>
      <div class="font-extrabold tracking-wide text-sm font-display" style="color:var(--ink)">SMART BARANGAY</div>
    </a>
    <div class="navbar-actions">
      <button class="theme-toggle-btn" onclick="toggleTheme()" title="Toggle dark mode">
        <i data-lucide="moon" class="icon-moon" style="width:16px;height:16px"></i>
        <i data-lucide="sun" class="icon-sun" style="width:16px;height:16px"></i>
      </button>
      <a href="login.php" class="btn-primary">Login</a>
    </div>
  </div>
  <div class="announce-strip" style="padding-top:32px">
    <?= sectionHeader('Announcements', 'All barangay notices and advisories') ?>
    <div class="space-y-3">
      <?php foreach (getAnnouncements() as $a): ?>
        <div class="card p-5">
          <div class="flex items-center justify-between mb-2">
            <span class="pill"><?= e($a['cat']) ?></span>
            <span class="text-xs" style="color:var(--sub)"><?= e($a['date']) ?></span>
          </div>
          <h3 class="font-bold text-sm mb-1" style="color:var(--ink)"><?= e($a['title']) ?></h3>
          <p class="text-sm" style="color:var(--sub)"><?= e($a['body']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
