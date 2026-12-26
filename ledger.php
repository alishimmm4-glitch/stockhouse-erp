<?php require 'config.php'; need(true);
$type = ($_GET['type'] ?? '') === 'purchase' ? 'purchase' : 'sale';
$party = $type === 'sale' ? 'customers' : 'suppliers';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['party'];
    $amount = (float)$_POST['amount'];
    if ($id && $amount > 0) {
        q('INSERT INTO payments(type,party_id,amount,paid_on) VALUES(?,?,?,CURDATE())', [$type, $id, $amount]);
    }
    header("Location: ledger.php?type=$type"); exit;
}
head($type === 'sale' ? 'Customer ledger' : 'Supplier ledger');
echo '<p><a class="btn" href="ledger.php?type=sale">Customers</a> <a class="btn" href="ledger.php?type=purchase">Suppliers</a></p>';
echo '<form method="post" class="card row">'.token().'<select name="party" required>'.options($party).'</select><input name="amount" type="number" step="0.01" min="0.01" placeholder="Amount paid" required><button class="btn">Save payment</button></form>';
$rows = q("SELECT name,
  (SELECT COALESCE(SUM(total),0) FROM docs WHERE type=? AND party_id=c.id) total,
  (SELECT COALESCE(SUM(amount),0) FROM payments WHERE type=? AND party_id=c.id) paid
  FROM $party c ORDER BY name", [$type, $type])->fetchAll();
foreach ($rows as &$r) $r['remaining'] = number_format($r['total'] - $r['paid'], 2);
unset($r);
echo '<section class="card">'; table($rows); echo '</section>';