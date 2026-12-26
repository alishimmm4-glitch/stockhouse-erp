<?php require 'config.php'; need(true); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pid=(int)$_POST['product'];$n=(int)$_POST['qty'];$why=trim($_POST['reason']);
 $db->beginTransaction();
 if($n && $why && q('UPDATE products SET stock=stock+? WHERE id=? AND stock+?>=0',[$n,$pid,$n])->rowCount()){ q('INSERT INTO adjustments(product_id,qty,reason,user_id) VALUES(?,?,?,?)',[$pid,$n,$why,$_SESSION['user']['id']]); $msg='Stock adjusted'; } else $msg='Invalid quantity or reason';
 $db->commit();
}
head('Stock adjustment'); if($msg)echo "<p class=msg>$msg</p>";
echo '<form method="post" class="card row">'.token().'<select name="product" required>'.options('products').'</select><input name="qty" type="number" placeholder="+5 or -2" required><input name="reason" placeholder="Reason" required><button class="btn">Save</button></form><section class="card">';
table(q('SELECT a.created_at date,p.name product,a.qty,a.reason FROM adjustments a JOIN products p ON p.id=a.product_id ORDER BY a.id DESC')->fetchAll()); echo '</section>';
