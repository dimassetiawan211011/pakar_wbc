<?php
require_once __DIR__.'/../../config/db.php';
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/auth.php'; require_admin();

if (is_post() && ($_POST['action'] ?? '')==='create') {
  $st = $pdo->prepare("INSERT INTO recommendations(code,title,content) VALUES (?,?,?)");
  $st->execute([$_POST['code'], $_POST['title'], $_POST['content']]);
  header('Location: rekomendasi.php'); exit;
}
if (isset($_GET['del'])) {
  $st = $pdo->prepare("DELETE FROM recommendations WHERE id=?");
  $st->execute([(int)$_GET['del']]);
  header('Location: rekomendasi.php'); exit;
}
$rows = $pdo->query("SELECT * FROM recommendations ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola Rekomendasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Rekomendasi</h3>
    <a class="btn btn-secondary" href="dashboard.php">Kembali</a>
  </div>

  <form method="post" class="card card-body mb-4">
    <input type="hidden" name="action" value="create">
    <div class="row g-2">
      <div class="col"><input class="form-control" name="code" placeholder="Kode (R_xxx)" required></div>
      <div class="col-4"><input class="form-control" name="title" placeholder="Judul" required></div>
      <div class="col-12"><textarea class="form-control" name="content" rows="4" placeholder="Isi rekomendasi" required></textarea></div>
      <div class="col-12"><button class="btn btn-primary" type="submit">Tambah</button></div>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>Kode</th><th>Judul</th><th>Isi</th><th></th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= h($r['code']) ?></td>
          <td><?= h($r['title']) ?></td>
          <td><?= nl2br(h($r['content'])) ?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="rekomendasi.php?del=<?= h($r['id']) ?>" onclick="return confirm('Hapus?')">Hapus</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
