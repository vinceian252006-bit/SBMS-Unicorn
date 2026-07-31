<?php
$pageTitle = 'Smart Barangay Management System';
require __DIR__ . '/includes/header.php';
$announcements = array_slice(getAnnouncements(), 0, 3);
?>
<div style="min-height:100vh;background:var(--paper)">
  <div class="navbar">
    <div class="flex items-center" style="gap:10px">
      <div class="rounded-full flex items-center justify-center shrink-0" style="width:40px;height:40px;background:var(--grad-green)">
        <i data-lucide="building-2" style="width:20px;height:20px;color:#fff"></i>
      </div>
      <div class="leading-tight">
        <div class="font-extrabold tracking-wide text-sm font-display" style="color:var(--ink)">SMART BARANGAY</div>
      </div>
    </div>
    <nav class="nav-links">
      <span>Home</span><span>Services</span><span>Announcements</span><span>About Us</span><span>Contact</span>
    </nav>
    <div class="navbar-actions">
      <button class="theme-toggle-btn" onclick="toggleTheme()" title="Toggle dark mode">
        <i data-lucide="moon" class="icon-moon" style="width:16px;height:16px"></i>
        <i data-lucide="sun" class="icon-sun" style="width:16px;height:16px"></i>
      </button>
      <a href="login.php" class="btn-ghost"><i data-lucide="lock" style="width:16px;height:16px"></i> Login</a>
      <a href="register.php" class="btn-primary">Register</a>
    </div>
  </div>

  <div class="hero">
    <div>
      <h1 class="font-display">SMART BARANGAY<br /><span>MANAGEMENT SYSTEM</span></h1>
      <p class="mt-3 text-sm" style="color:var(--sub)">with Integrated Online Citizen Services and Digital Records Management</p>
      <p class="mt-2 text-sm max-w-lg" style="color:var(--sub)">A digital solution for a faster, easier, and more efficient barangay service.</p>
      <div class="flex gap-3 mt-7">
        <a href="login.php" class="btn-primary"><i data-lucide="lock" style="width:16px;height:16px"></i> Login</a>
        <a href="register.php" class="btn-ghost"><i data-lucide="user-round" style="width:16px;height:16px"></i> Register</a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="card p-8" style="width:100%;max-width:20rem;text-align:center">
        <div class="flex justify-center mb-3">
          <div class="rounded-full flex items-center justify-center shrink-0" style="width:64px;height:64px;background:var(--grad-green)">
            <i data-lucide="building-2" style="width:32px;height:32px;color:#fff"></i>
          </div>
        </div>
        <div class="font-bold text-sm" style="color:var(--ink)">Barangay Hall</div>
        <div class="text-xs mt-1" style="color:var(--sub)">Serving residents online, anytime.</div>
      </div>
    </div>
  </div>

  <div class="announce-strip">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-bold font-display" style="color:var(--ink)">Announcements</h3>
      <a href="announcements.php" class="text-xs font-semibold" style="color:var(--green)">View All</a>
    </div>
    <div class="grid sm-grid-3" style="gap:16px">
      <?php foreach ($announcements as $a): ?>
        <div class="card p-4">
          <i data-lucide="megaphone" style="width:16px;height:16px;color:var(--green);margin-bottom:8px"></i>
          <div class="text-sm font-semibold" style="color:var(--ink)"><?= e($a['title']) ?></div>
          <div class="text-xs mt-1" style="color:var(--sub)"><?= e($a['date']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="footer">
    <div class="footer-grid">
      <div>
        <h4>About the System</h4>
        <p style="color:rgba(255,255,255,0.6);font-size:12px;line-height:1.6">This system allows residents to request documents, file complaints, book appointments, and view announcements online.</p>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul style="font-size:12px"><li>Home</li><li>Services</li><li>Announcements</li><li>About Us</li><li>Contact</li></ul>
      </div>
      <div>
        <h4>Contact Us</h4>
        <ul style="font-size:12px">
          <li class="flex items-center gap-2"><i data-lucide="map-pin" style="width:13px;height:13px"></i> Barangay Hall</li>
          <li class="flex items-center gap-2"><i data-lucide="phone" style="width:13px;height:13px"></i> (123) 456-7890</li>
          <li class="flex items-center gap-2"><i data-lucide="mail" style="width:13px;height:13px"></i> barangay@example.com</li>
          <li class="flex items-center gap-2"><i data-lucide="facebook" style="width:13px;height:13px"></i> fb.com/barangay</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">© 2026 Smart Barangay Management System. All rights reserved.</div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
