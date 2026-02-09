<?php
require_once __DIR__.'/../../config/db.php';
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/auth.php'; require_admin();

// Create
if (is_post() && isset($_POST['action']) && $_POST['action']==='create') {
  $st = $pdo->prepare("INSERT INTO symptoms(code,name,category,input_type,enum_options) VALUES (?,?,?,?,?)");
  $st->execute([$_POST['code'], $_POST['name'], $_POST['category'], $_POST['input_type'], $_POST['enum_options'] ?: null]);
  header('Location: gejala.php'); exit;
}

// Delete
if (isset($_GET['del'])) {
  $st = $pdo->prepare("DELETE FROM symptoms WHERE id=?");
  $st->execute([(int)$_GET['del']]);
  header('Location: gejala.php'); exit;
}

$rows = $pdo->query("SELECT * FROM symptoms ORDER BY category, id")->fetchAll(PDO::FETCH_ASSOC);
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola Gejala</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Gejala</h3>
    <a class="btn btn-secondary" href="dashboard.php">Kembali</a>
  </div>

  <form method="post" class="card card-body mb-4">
    <input type="hidden" name="action" value="create">
    <div class="row g-2">
      <div class="col"><input class="form-control" name="code" placeholder="Kode (Gxx)" required></div>
      <div class="col-5"><input class="form-control" name="name" placeholder="Nama gejala" required></div>
      <div class="col"><input class="form-control" name="category" placeholder="Kategori" required></div>
      <div class="col">
        <select class="form-select" name="input_type">
          <option value="bool">bool</option>
          <option value="enum">enum</option>
        </select>
      </div>
      <div class="col"><input class="form-control" name="enum_options" placeholder="opsi enum: a|b|c"></div>
      <div class="col"><button class="btn btn-primary w-100" type="submit">Tambah</button></div>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Tipe</th><th>Opsi</th><th></th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= h($r['code']) ?></td>
          <td><?= h($r['name']) ?></td>
          <td><?= h($r['category']) ?></td>
          <td><?= h($r['input_type']) ?></td>
          <td><?= h($r['enum_options']) ?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="gejala.php?del=<?= h($r['id']) ?>" onclick="return confirm('Hapus?')">Hapus</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
