# Smart Barangay Management System — PHP + MySQL version

## What changed from the old JS version
- Every page is now a real `.php` file with server-rendered HTML/CSS. No more
  `innerHTML` templating in JS.
- JS (`assets/js/app.js`) is now tiny — just sidebar toggle, modal open/close,
  and the dark mode toggle.
- `database/schema.sql` has the full MySQL schema + seed data matching the
  old mock data.
- `config/db.php` has both mysqli and PDO connections ready, but they're not
  used yet — see "Mock mode" below.

## Mock mode (current state)
`MOCK_MODE` in `config/db.php` is `true`. All data comes from PHP arrays in
`includes/functions.php` (`$MOCK_RESIDENTS`, `$MOCK_REQUESTS`, etc.) so you
can browse every page right now without setting up MySQL.

Forms (add resident, approve/reject request, new announcement, submit a
document request, file a complaint, book an appointment) currently just show
a confirmation message — nothing is saved yet, since the arrays reset on
every page load. Comments marked `DEMO:` in each file mark exactly where a
real `INSERT`/`UPDATE` query should go.

Login/Register are also mock: any username/password logs you in as a
resident, and there's an underlined "Log in as Barangay Official / Staff"
link that logs you in as admin. Nothing checks the `users` table yet.

## Going live (next round)
1. Import `database/schema.sql` into MySQL.
2. Set `MOCK_MODE` to `false` in `config/db.php` and fill in `DB_USER`/`DB_PASS`.
3. In `includes/functions.php`, replace each `get*()` function body with a
   real query (mysqli or PDO — both are already connected in `config/db.php`).
4. Build real login: query `users` by username, `password_verify()` the
   password, then set `$_SESSION['user_name']` and `$_SESSION['user_role']`
   the same way `login.php` does now.
5. Wire up the `DEMO:`-tagged form handlers to real `INSERT`/`UPDATE`
   statements (use prepared statements — none of the current mock code does
   real SQL, so there's nothing to accidentally leave vulnerable).

## Dark mode
- Toggle button in the topbar (app pages) and navbar (landing page) via
  `toggleTheme()` in `app.js`.
- On first visit, it follows the OS/browser preference
  (`prefers-color-scheme`). Once the user taps the toggle, that choice is
  saved to `localStorage` and overrides the OS setting from then on.
- Colors live as CSS variables in `assets/css/style.css` — light values in
  `:root`, dark overrides in `[data-theme="dark"]`.

## Folder structure
```
config/db.php          – DB connection (mysqli + PDO), MOCK_MODE flag
database/schema.sql     – MySQL schema + seed data
includes/               – header, footer, sidebar, topbar, functions/data
assets/css/style.css    – all styling, incl. dark mode
assets/js/app.js        – sidebar toggle, modals, theme toggle
index.php, login.php, register.php, logout.php, login-staff.php,
announcements.php        – public pages
admin/                  – dashboard, residents, requests, complaints,
                           appointments, announcements, reports, accounts
resident/                – dashboard, new-request, my-requests, complaint,
                           appointments, announcements, profile
```

## Running it
Point a PHP 8+ dev server at the project root, e.g.:
```
php -S localhost:8000
```
Then open `http://localhost:8000/`.
