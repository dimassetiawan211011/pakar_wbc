<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../lib/helpers.php';
$rows = $pdo->query("SELECT code,name,category,input_type,enum_options FROM symptoms ORDER BY category, code")->fetchAll(PDO::FETCH_ASSOC);
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Gejala WBC</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/app.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">SP WBC</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="diagnosa.php">Diagnosa</a></li>
        <li class="nav-item"><a class="nav-link" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link active" href="gejala.php">Gejala</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="container container-narrow">
  <h3 class="mb-3">Daftar Gejala</h3>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Tipe</th><th>Opsi</th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= h($r['code']) ?></td>
          <td><?= h($r['name']) ?></td>
          <td><?= h($r['category']) ?></td>
          <td><?= h($r['input_type']) ?></td>
          <td><?= h($r['enum_options']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
