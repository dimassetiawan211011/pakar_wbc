<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../lib/helpers.php';
require_once __DIR__.'/../lib/inference.php';

if (is_post()) {
  // Kumpulkan fakta dari form
  $facts = [];
  foreach ($_POST as $k=>$v) {
    if (str_starts_with($k,'sym_')) {
      $code = substr($k,4);
      $facts[$code] = $v;
    }
  }
  $inf = runBackwardChaining($pdo, $facts, 'WBC');

  // Simpan diagnosis
  $pestId = $pdo->query("SELECT id FROM pests WHERE code='WBC'")->fetchColumn();
  $stmt = $pdo->prepare("INSERT INTO diagnoses(pest_id,result_key,result_value,location) VALUES (?,?,?,?)");
  $stmt->execute([$pestId,$inf['result_key'],$inf['result_value'],'Tirto Sari II, Bakalan, Purwantoro, Wonogiri']);
  $diagId = $pdo->lastInsertId();

  // Simpan detail
  $symStmt = $pdo->query("SELECT id, code FROM symptoms");
  $symAll  = $symStmt->fetchAll(PDO::FETCH_KEY_PAIR);
  $ins = $pdo->prepare("INSERT INTO diagnosis_details(diagnosis_id,symptom_id,value_str) VALUES (?,?,?)");
  foreach ($facts as $code=>$val) {
    if (isset($symAll[$code])) $ins->execute([$diagId, $symAll[$code], (string)$val]);
  }

  // Rekomendasi default dari rule
  if (!empty($inf['recommendation_id'])) {
    $pdo->prepare("INSERT INTO diagnosis_recommendations(diagnosis_id,recommendation_id) VALUES (?,?)")
        ->execute([$diagId,$inf['recommendation_id']]);
  }
  header("Location: detail.php?id=".$diagId);
  exit;
}

// GET - tampilkan form gejala
$sym = $pdo->query("SELECT * FROM symptoms ORDER BY category, id")->fetchAll(PDO::FETCH_ASSOC);
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Diagnosa WBC</title>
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
        <li class="nav-item"><a class="nav-link active" href="diagnosa.php">Diagnosa</a></li>
        <li class="nav-item"><a class="nav-link" href="riwayat.php">Riwayat</a></li>
        <li class="nav-item"><a class="nav-link" href="gejala.php">Gejala</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container container-narrow">
  <h3 class="mb-3">Form Diagnosa Gejala</h3>
  <form method="post" class="card card-body">
    <?php
      $current = null;
      foreach ($sym as $s) {
        if ($current !== $s['category']) {
          if ($current !== null) echo '<hr>';
          $current = $s['category'];
          echo '<h5 class="mt-2">'.h($current).'</h5>';
        }
        echo '<div class="mb-2">';
        if ($s['input_type']==='bool') {
          echo '<div class="form-check">
                  <input class="form-check-input" type="checkbox" value="true" id="sym_'.$s['code'].'" name="sym_'.$s['code'].'">
                  <label class="form-check-label" for="sym_'.$s['code'].'">'.h($s['name']).'</label>
                </div>';
        } else {
          $opts = explode('|', (string)$s['enum_options']);
          echo '<label class="form-label">'.h($s['name']).'</label>
                <select class="form-select" name="sym_'.$s['code'].'" id="sym_'.$s['code'].'">
                  <option value="">- pilih -</option>';
          foreach ($opts as $o) {
            $o = trim($o);
            echo '<option value="'.h($o).'">'.h(ucfirst($o)).'</option>';
          }
          echo '</select>';
        }
        echo '</div>';
      }
    ?>
    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-success" type="submit">Proses Diagnosa</button>
      <button class="btn btn-outline-secondary" type="reset">Reset</button>
    </div>
  </form>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
