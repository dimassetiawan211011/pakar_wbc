<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../lib/helpers.php';
$rows = $pdo->query("SELECT id, diagnosed_at, result_value, location FROM diagnoses ORDER BY diagnosed_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Riwayat Diagnosa</title>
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
        <li class="nav-item"><a class="nav-link active" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container container-narrow">
  <h3 class="mb-3">Riwayat Diagnosa</h3>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>Tanggal</th><th>Hasil</th><th>Lokasi</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= h($r['diagnosed_at']) ?></td>
          <td><span class="badge text-bg-success"><?= h($r['result_value']) ?></span></td>
          <td><?= h($r['location']) ?></td>
          <td><a class="btn btn-sm btn-outline-secondary" href="detail.php?id=<?= h($r['id']) ?>">Detail</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
