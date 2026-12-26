<?php require 'config.php'; need();
$d=q('SELECT * FROM docs WHERE id=?',[(int)($_GET['id']??0)])->fetch(); if(!$d||($d['type']==='purchase'&&!admin()))die('Not found');
$party=q('SELECT name FROM '.($d['type']==='sale'?'customers':'suppliers').' WHERE id=?',[$d['party_id']])->fetchColumn();
head(ucfirst($d['type']).' invoice #'.$d['id']);
echo '<section class="card"><p><b>'.e($party).'</b><br>'.e($d['created_at']).'</p>';
table(q('SELECT p.name item,i.qty,i.price rate,i.qty*i.price amount FROM items i JOIN products p ON p.id=i.product_id WHERE doc_id=?',[$d['id']])->fetchAll());
echo '<h2>Total: Rs '.number_format($d['total'],2).'</h2><button class="btn" onclick="print()">Print</button></section>';
