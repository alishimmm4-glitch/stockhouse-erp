<?php require 'config.php'; need();
$types=admin()?['sales','purchases','inventory','profit']:['sales','inventory'];
$r=$_GET['r']??'sales'; if(!in_array($r,$types))$r='sales';
$s=trim($_GET['s']??'');$from=$_GET['from']??'';$to=$_GET['to']??'';
$a=$from?:'2000-01-01';$b=$to?:'2099-12-31';$like="%$s%";
if($r==='inventory')$rows=q('SELECT p.name product,c.name category,b.name brand,p.stock,p.reorder_level,p.price,p.stock*p.cost stock_value FROM products p JOIN categories c ON c.id=p.category_id JOIN brands b ON b.id=p.brand_id WHERE p.name LIKE ? OR c.name LIKE ? OR b.name LIKE ? ORDER BY p.name',[$like,$like,$like])->fetchAll();
elseif($r==='profit'){
 $sum=fn($sql)=>(float)q($sql,[$a,$b])->fetchColumn();
 $sales=$sum("SELECT COALESCE(SUM(total),0) FROM docs WHERE type='sale' AND DATE(created_at) BETWEEN ? AND ?");
 $cost=$sum("SELECT COALESCE(SUM(i.qty*i.cost),0) FROM items i JOIN docs d ON d.id=i.doc_id WHERE d.type='sale' AND DATE(d.created_at) BETWEEN ? AND ?");
 $exp=$sum('SELECT COALESCE(SUM(amount),0) FROM expenses WHERE spent_on BETWEEN ? AND ?');
 $rows=[];foreach(['Sales'=>$sales,'Cost of goods sold'=>$cost,'Gross profit'=>$sales-$cost,'Expenses'=>$exp,'Net profit / loss'=>$sales-$cost-$exp] as $k=>$v)$rows[]=['item'=>$k,'amount'=>number_format($v,2,'.','')];
}else{$party=$r==='sales'?'customers':'suppliers';
 $rows=q("SELECT d.id invoice,d.created_at date,c.name,d.total FROM docs d JOIN $party c ON c.id=d.party_id WHERE d.type=? AND (c.name LIKE ? OR d.id=?) AND DATE(d.created_at) BETWEEN ? AND ? ORDER BY d.id DESC",[$r==='sales'?'sale':'purchase',$like,(int)$s,$a,$b])->fetchAll();}
if(isset($_GET['csv'])){ header('Content-Type: text/csv');header("Content-Disposition: attachment; filename=$r.csv");$o=fopen('php://output','w');
 if($rows)fputcsv($o,array_keys($rows[0]),',','"','');
 foreach($rows as $x)fputcsv($o,array_map(fn($v)=>preg_match('/^[=+@]|^-(?![0-9.]+$)/',(string)$v)?"'$v":$v,$x),',','"','');exit;}
head(ucfirst($r).' report');
echo '<form class="card row"><select name="r" aria-label="Report">';foreach($types as $o)echo "<option value=\"$o\"".($o===$r?' selected':'').'>'.ucfirst($o).'</option>';
echo '</select><input name="s" placeholder="Search" value="'.e($s).'"><input type="date" name="from" aria-label="From" value="'.e($from).'"><input type="date" name="to" aria-label="To" value="'.e($to).'"><button class="btn">Show</button><button class="btn" name="csv" value="1">Export CSV</button><button class="btn" type="button" onclick="print()">Print</button></form><section class="card">';
if($r==='sales'||$r==='purchases'){foreach($rows as &$x)$x['action']="<a href='invoice.php?id={$x['invoice']}'>View</a>";unset($x);}
table($rows); echo '</section>';
