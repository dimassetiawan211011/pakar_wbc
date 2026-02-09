<?php require_once __DIR__.'/../../config/db.php'; require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/auth.php'; require_admin(); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">Admin SP WBC</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="gejala.php">Gejala</a></li>
        <li class="nav-item"><a class="nav-link" href="aturan.php">Aturan</a></li>
        <li class="nav-item"><a class="nav-link" href="rekomendasi.php">Rekomendasi</a></li>
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="row g-3">
    <div class="col-md-4"><a class="btn btn-outline-primary w-100 py-3" href="gejala.php">Kelola Gejala</a></div>
    <div class="col-md-4"><a class="btn btn-outline-primary w-100 py-3" href="aturan.php">Kelola Aturan</a></div>
    <div class="col-md-4"><a class="btn btn-outline-primary w-100 py-3" href="rekomendasi.php">Kelola Rekomendasi</a></div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
