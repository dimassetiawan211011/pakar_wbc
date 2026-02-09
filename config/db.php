<?php
$dsn = 'mysql:host=localhost;dbname=sp_wbc;charset=utf8mb4';
$user = 'root';     // ganti sesuai MySQL Anda
$pass = '';         // ganti sesuai MySQL Anda
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  die('DB connection failed: ' . $e->getMessage());
}
