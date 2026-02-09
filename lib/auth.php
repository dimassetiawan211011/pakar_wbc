<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../config/db.php';

function auth_login($email, $password) {
  global $pdo;
  $st = $pdo->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email=? LIMIT 1");
  $st->execute([$email]);
  $u = $st->fetch(PDO::FETCH_ASSOC);
  if (!$u) return false;
  if (!password_verify($password, $u['password_hash'])) return false;
  $_SESSION['admin'] = [
    'id' => $u['id'],
    'name' => $u['name'],
    'email' => $u['email'],
    'role' => $u['role'],
  ];
  return true;
}

function auth_logout() {
  $_SESSION['admin'] = null;
  unset($_SESSION['admin']);
  session_destroy();
}

function current_admin() {
  return $_SESSION['admin'] ?? null;
}

function require_admin() {
  if (!current_admin()) {
    header('Location: login.php?next=' . urlencode($_SERVER['REQUEST_URI'] ?? 'dashboard.php'));
    exit;
  }
}
