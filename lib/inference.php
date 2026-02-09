<?php
require_once __DIR__.'/../config/db.php';

/**
 * Evaluate operator
 */
function evalOp($userVal, $op, $ruleVal) {
  $userVal = is_bool($userVal) ? ($userVal ? 'true':'false') : (string)$userVal;
  $ruleVal = is_bool($ruleVal) ? ($ruleVal ? 'true':'false') : (string)$ruleVal;

  if ($op === '=')   return $userVal === $ruleVal;
  if ($op === '!=')  return $userVal !== $ruleVal;
  if ($op === 'in')  { $set = explode('|', $ruleVal); return in_array($userVal, $set, true); }
  if ($op === '>=') {
    $order = ['rendah'=>1,'sedang'=>2,'tinggi'=>3,'<4'=>1,'4-8'=>2,'>8'=>3,'true'=>2,'false'=>1];
    return ($order[$userVal] ?? 0) >= ($order[$ruleVal] ?? 0);
  }
  return false;
}

/**
 * Backward chaining untuk WBC_Tingkat
 * facts: array ['G01'=>'true', 'G05'=>'sedang', ...]
 */
function runBackwardChaining(PDO $pdo, array $facts, $pestCode='WBC') {
  // Ambil pest_id
  $stmt = $pdo->prepare("SELECT id FROM pests WHERE code=?");
  $stmt->execute([$pestCode]);
  $pestId = $stmt->fetchColumn();
  if (!$pestId) return ['result_key'=>'WBC_Tingkat', 'result_value'=>'Tidak Teridentifikasi', 'rule_id'=>null, 'recommendation_id'=>null];

  $sql = "SELECT * FROM rules WHERE pest_id=? AND conclusion_key='WBC_Tingkat' ORDER BY priority DESC";
  $st  = $pdo->prepare($sql);
  $st->execute([$pestId]);
  $rules = $st->fetchAll(PDO::FETCH_ASSOC);

  foreach ($rules as $r) {
    $prem = json_decode($r['premises_json'], true) ?? [];
    $ok = true;
    foreach ($prem as $p) {
      $code = $p['symptom'] ?? null;
      $op   = $p['op'] ?? '=';
      $val  = $p['value'] ?? null;
      $userVal = $facts[$code] ?? null;
      if (!evalOp((string)$userVal, $op, $val)) { $ok=false; break; }
    }
    if ($ok) {
      return [
        'result_key'   => $r['conclusion_key'],
        'result_value' => $r['conclusion_value'],
        'rule_id'      => $r['id'],
        'recommendation_id' => $r['recommendation_id'] ?? null,
      ];
    }
  }
  return ['result_key'=>'WBC_Tingkat','result_value'=>'Tidak Teridentifikasi','rule_id'=>null,'recommendation_id'=>null];
}
