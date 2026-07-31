<?php
if (session_status() === PHP_SESSION_NONE) session_start();
/* DEMO / MOCK AUTH — see note in login.php */
$_SESSION['user_name'] = 'Admin User';
$_SESSION['user_role'] = 'admin';
header('Location: admin/dashboard.php');
exit;
