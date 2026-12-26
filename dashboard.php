<?php require 'config.php'; need(); head('Dashboard');
$v=fn($s)=>(float)q($s)->fetchColumn();
$sales=$v("SELECT COALESCE(SUM(total),0) FROM docs WHERE type='sale'");
$c=['Total products'=>$v('SELECT COUNT(*) FROM products'),'Stock value'=>$v('SELECT COALESCE(SUM(stock*cost),0) FROM products'),'Sales'=>$sales,'Purchases'=>$v("SELECT COALESCE(SUM(total),0) FROM docs WHERE type='purchase'"),'Expenses'=>$v('SELECT COALESCE(SUM(amount),0) FROM expenses')];
if(admin()){$gross=$sales-$v("SELECT COALESCE(SUM(i.qty*i.cost),0) FROM items i JOIN docs d ON d.id=i.doc_id WHERE d.type='sale'");$c['Gross profit']=$gross;$c['Net profit / loss']=$gross-$c['Expenses'];}
$links=['entry.php?type=sale'=>'New sale / invoice','manage.php?t=products'=>'Products','manage.php?t=customers'=>'Customers','reports.php?r=sales'=>'Sales report','reports.php?r=inventory'=>'Inventory report'];
if(admin())$links+=['entry.php?type=purchase'=>'New purchase','manage.php?t=categories'=>'Categories','manage.php?t=brands'=>'Brands','manage.php?t=suppliers'=>'Suppliers','adjust.php'=>'Stock adjustment','manage.php?t=expenses'=>'Expenses','reports.php?r=purchases'=>'Purchase report','reports.php?r=profit'=>'Profit / loss','manage.php?t=users'=>'Users'];
echo '<section class="card"><h2>Quick actions</h2><div class="row">';foreach($links as $u=>$n)echo "<a class=btn href=\"$u\">$n</a>";echo '</div></section>';
echo '<div class="kpis">';foreach($c as $k=>$n)echo "<div class=card>$k<b>".number_format($n).'</b></div>';
echo '</div><section class="card"><h2>Low stock alerts</h2>';table(q('SELECT name product,stock,reorder_level FROM products WHERE stock<=reorder_level ORDER BY stock')->fetchAll());echo '</section>';

function panel($title,$sql){echo "<section class=card><h2>$title</h2>";table(q($sql)->fetchAll());echo '</section>';}
panel('Recent sales',"SELECT d.id invoice,c.name customer,d.total,d.created_at date FROM docs d JOIN customers c ON c.id=d.party_id WHERE d.type='sale' ORDER BY d.id DESC LIMIT 5");
if(admin()){
 panel('Recent purchases',"SELECT d.id invoice,s.name supplier,d.total,d.created_at date FROM docs d JOIN suppliers s ON s.id=d.party_id WHERE d.type='purchase' ORDER BY d.id DESC LIMIT 5");
 panel('Recent expenses','SELECT title,amount,spent_on date FROM expenses ORDER BY spent_on DESC,id DESC LIMIT 5');
 panel('Recent stock adjustments','SELECT p.name product,a.qty,a.reason,a.created_at date FROM adjustments a JOIN products p ON p.id=a.product_id ORDER BY a.id DESC LIMIT 5');
}
$data = q("SELECT DATE(created_at) d, SUM(total) t FROM docs WHERE type='sale' AND created_at >= CURDATE() - INTERVAL 6 DAY GROUP BY DATE(created_at)")->fetchAll(PDO::FETCH_KEY_PAIR);
$today = q('SELECT CURDATE()')->fetchColumn();
$max = $data ? max($data) : 1;
echo '<section class="card"><h2>Last 7 days sales</h2><div class="chart">';
for ($i = 6; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("$today -$i day"));
    $total = (float)($data[$day] ?? 0);
    $height = round($total / $max * 150);
    echo '<div>'.number_format($total).'<span style="height:'.$height.'px"></span>'.date('D', strtotime($day)).'</div>';
}
echo '</div></section>';