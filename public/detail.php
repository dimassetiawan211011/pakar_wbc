<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../lib/helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM diagnoses WHERE id=?");
$stmt->execute([$id]);
$diag = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$diag) { http_response_code(404); echo "Data tidak ditemukan"; exit; }

$det = $pdo->prepare("SELECT s.code, s.name, d.value_str FROM diagnosis_details d JOIN symptoms s ON s.id=d.symptom_id WHERE d.diagnosis_id=?");
$det->execute([$id]);
$details = $det->fetchAll(PDO::FETCH_ASSOC);

$recs = $pdo->prepare("SELECT r.title, r.content FROM diagnosis_recommendations dr JOIN recommendations r ON r.id=dr.recommendation_id WHERE dr.diagnosis_id=?");
$recs->execute([$id]);
$recom = $recs->fetchAll(PDO::FETCH_ASSOC);
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Diagnosa</title>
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
        <li class="nav-item"><a class="nav-link" href="gejala.php">Gejala</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container container-narrow">
  <h3 class="mb-3">Detail Diagnosa #<?= h($diag['id']) ?></h3>
  <div class="mb-3">
    <span class="badge text-bg-success badge-space"><?= h($diag['result_key']) ?></span>
    <span class="badge text-bg-primary"><?= h($diag['result_value']) ?></span>
  </div>
  <p class="text-muted small mb-4">Waktu: <?= h($diag['diagnosed_at']) ?> | Lokasi: <?= h($diag['location']) ?></p>

  <h5>Gejala yang Diamati</h5>
  <ul>
    <?php foreach ($details as $d): ?>
      <li><strong><?= h($d['name']) ?></strong> (<?= h($d['code']) ?>): <?= h($d['value_str']) ?></li>
    <?php endforeach; ?>
  </ul>

  <h5 class="mt-4">Rekomendasi Pengendalian</h5>
  <?php if (!$recom): ?>
    <div class="alert alert-warning">Belum ada rekomendasi spesifik dari rule. Silakan konsultasi POPT setempat.</div>
  <?php else: ?>
    <?php foreach ($recom as $r): ?>
      <div class="card mb-2"><div class="card-body">
        <h6 class="card-title"><?= h($r['title']) ?></h6>
        <p class="card-text"><?= nl2br(h($r['content'])) ?></p>
      </div></div>
    <?php endforeach; ?>
  <?php endif; ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
