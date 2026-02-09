<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../lib/helpers.php';
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Pakar WBC</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/app.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">SP Wereng Batang Coklat</a>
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
  <div class="p-5 mb-4 bg-light rounded-3">
    <div class="container-fluid py-5">
      <h1 class="display-6">Wereng Batang Coklat (WBC)</h1>
      <p class="col-md-10 fs-5">
        WBC (Nilaparvata lugens) adalah hama utama padi yang mengisap cairan batang, menyebabkan
        gejala <em>hopperburn</em> (daun coklat dan rebah) serta penurunan hasil panen.
        Sistem ini membantu <strong>diagnosa cepat</strong> tingkat serangan dan
        menampilkan <strong>rekomendasi pengendalian</strong> berbasis PHT.
      </p>
      <a class="btn btn-success btn-lg" href="diagnosa.php">Mulai Diagnosa</a>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100"><div class="card-body">
        <h5 class="card-title">Gejala Umum</h5>
        <p class="card-text">Daun menguning tidak merata, populasi nimfa/dewasa di pangkal batang, hingga hopperburn saat populasi tinggi.</p>
      </div></div>
    </div>
    <div class="col-md-4">
      <div class="card h-100"><div class="card-body">
        <h5 class="card-title">Dampak</h5>
        <p class="card-text">Penurunan vigor tanaman, pertumbuhan terhambat, dan potensi gagal panen jika tidak ditangani.</p>
      </div></div>
    </div>
    <div class="col-md-4">
      <div class="card h-100"><div class="card-body">
        <h5 class="card-title">Pengendalian</h5>
        <p class="card-text">Utamakan PHT: kultur teknis, musuh alami, pemantauan rutin, dan penggunaan kimia sesuai anjuran POPT.</p>
      </div></div>
    </div>
  </div>

  <hr class="my-5">
  <p class="text-muted small">Cakupan: Kelompok Tani Tirto Sari II, Desa Bakalan, Purwantoro, Wonogiri – Jawa Tengah.</p>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
