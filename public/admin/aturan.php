<?php
require_once __DIR__.'/../../config/db.php';
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/auth.php'; require_admin();

// Data bantu
$pestId = $pdo->query("SELECT id FROM pests WHERE code='WBC'")->fetchColumn();
$sym = $pdo->query("SELECT code,name FROM symptoms ORDER BY code")->fetchAll(PDO::FETCH_ASSOC);
$rec = $pdo->query("SELECT id, title FROM recommendations ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Create
if (is_post() && ($_POST['action'] ?? '')==='create') {
  $premises = json_decode($_POST['premises_json'] ?? '[]', true);
  $st = $pdo->prepare("INSERT INTO rules(pest_id,name,premises_json,conclusion_key,conclusion_value,recommendation_id,priority) VALUES (?,?,?,?,?,?,?)");
  $st->execute([
    $pestId,
    $_POST['name'],
    json_encode($premises, JSON_UNESCAPED_UNICODE),
    'WBC_Tingkat',
    $_POST['conclusion_value'],
    $_POST['recommendation_id'] ?: null,
    (int)($_POST['priority'] ?? 0)
  ]);
  header('Location: aturan.php'); exit;
}

// Delete
if (isset($_GET['del'])) {
  $st = $pdo->prepare("DELETE FROM rules WHERE id=?");
  $st->execute([(int)$_GET['del']]);
  header('Location: aturan.php'); exit;
}

$rows = $pdo->query("SELECT r.*, (SELECT title FROM recommendations WHERE id=r.recommendation_id) AS rec_title FROM rules r WHERE pest_id={$pestId} ORDER BY priority DESC")->fetchAll(PDO::FETCH_ASSOC);
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola Aturan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Aturan (Backward Chaining)</h3>
    <a class="btn btn-secondary" href="dashboard.php">Kembali</a>
  </div>

  <div class="card card-body mb-4">
    <form method="post">
      <input type="hidden" name="action" value="create">
      <div class="row g-2">
        <div class="col-6"><input class="form-control" name="name" placeholder="Nama aturan" required></div>
        <div class="col-3">
          <select class="form-select" name="conclusion_value">
            <option value="Ringan">Ringan</option>
            <option value="Sedang">Sedang</option>
            <option value="Berat">Berat</option>
          </select>
        </div>
        <div class="col-3"><input class="form-control" name="priority" placeholder="Prioritas (angka)" value="10"></div>
        <div class="col-6">
          <select class="form-select" name="recommendation_id">
            <option value="">(tanpa rekomendasi)</option>
            <?php foreach($rec as $r): ?>
              <option value="<?= h($r['id']) ?>"><?= h($r['title']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="col-12">
          <label class="form-label">Premis</label>
          <div id="premises-list" class="mb-2"></div>
          <div class="row g-2 align-items-end" id="premise-form">
            <div class="col-md-4">
              <label class="form-label">Gejala</label>
              <select class="form-select" id="p-symptom">
                <?php foreach($sym as $s): ?><option value="<?= h($s['code']) ?>"><?= h($s['code']) ?> — <?= h($s['name']) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Operator</label>
              <select class="form-select" id="p-op">
                <option value="=">=</option>
                <option value="!=">!=</option>
                <option value="in">in</option>
                <option value=">=">>= (ordinal)</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Nilai</label>
              <input class="form-control" id="p-value" placeholder="true / rendah|sedang">
            </div>
            <div class="col-md-2">
              <button class="btn btn-outline-primary w-100" type="button" id="add-premise">Tambah</button>
            </div>
          </div>
          <input type="hidden" name="premises_json" id="premises_json" value="[]">
          <div class="form-text">Tambahkan satu per satu premis. Contoh nilai: <code>true</code> atau <code>rendah|sedang</code> untuk operator <em>in</em>.</div>
        </div>
        <script>
          const list = document.getElementById('premises-list');
          const inputHidden = document.getElementById('premises_json');
          const items = [];
          function render() {
            inputHidden.value = JSON.stringify(items);
            let html = '';
            items.forEach((it, idx) => {
              html += `<span class="badge text-bg-secondary me-2 mb-2">(${idx+1}) ${it.symptom} ${it.op} ${it.value} <button type="button" class="btn btn-sm btn-light ms-1" onclick="removePrem(${idx})">x</button></span>`;
            });
            list.innerHTML = html || '<div class="text-muted">Belum ada premis.</div>';
          }
          function removePrem(i){ items.splice(i,1); render(); }
          document.getElementById('add-premise').addEventListener('click', () => {
            const s = document.getElementById('p-symptom').value;
            const o = document.getElementById('p-op').value;
            const v = document.getElementById('p-value').value.trim();
            if(!s || !o || !v){ alert('Lengkapi gejala/operator/nilai'); return; }
            items.push({symptom:s, op:o, value:v});
            document.getElementById('p-value').value='';
            render();
          });
          render();
        </script>

          <textarea class="form-control" name="premises_json" rows="5" placeholder='[{"symptom":"G03","op":"=","value":"true"},{"symptom":"G05","op":"in","value":"rendah|sedang"}]'></textarea>
          <div class="form-text">Gunakan kode gejala dari daftar di bawah. Operator: =, !=, in, >=</div>
        </div>
        <div class="col-12"><button class="btn btn-primary" type="submit">Tambah Aturan</button></div>
      </div>
    </form>
  </div>

  <div class="mb-3">
    <h5>Daftar Gejala (kode → nama)</h5>
    <ul>
      <?php foreach($sym as $s): ?>
        <li><code><?= h($s['code']) ?></code> — <?= h($s['name']) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="table-responsive">
    <table class="table table-striped">
      <thead><tr><th>Nama</th><th>Kesimpulan</th><th>Prioritas</th><th>Rekomendasi</th><th>Premis</th><th></th></tr></thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= h($r['name']) ?></td>
          <td><?= h($r['conclusion_key']) ?> = <strong><?= h($r['conclusion_value']) ?></strong></td>
          <td><?= h($r['priority']) ?></td>
          <td><?= h($r['rec_title']) ?></td>
          <td><pre class="m-0 small"><?= h($r['premises_json']) ?></pre></td>
          <td><a class="btn btn-sm btn-outline-danger" href="aturan.php?del=<?= h($r['id']) ?>" onclick="return confirm('Hapus aturan?')">Hapus</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
