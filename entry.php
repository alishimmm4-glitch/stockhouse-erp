<?php require 'config.php';
$type=($_GET['type']??'')==='purchase'?'purchase':'sale'; need($type==='purchase'); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{ $db->beginTransaction();
  q('INSERT INTO docs(type,party_id,user_id) VALUES(?,?,?)',[$type,(int)$_POST['party'],$_SESSION['user']['id']]); $doc=$db->lastInsertId(); $total=0;
  if(!(int)$_POST['party'])throw new Exception('Select a name');
  foreach($_POST['product'] as $i=>$pid){ if(!$pid)continue; $qty=(int)$_POST['qty'][$i];
   $p=q('SELECT * FROM products WHERE id=? FOR UPDATE',[$pid])->fetch(); if(!$p||$qty<1)throw new Exception('Enter a valid product and quantity');
   if($type==='sale'){ if($p['stock']<$qty)throw new Exception('Not enough stock for '.$p['name']); $price=$p['price'];$cost=$p['cost'];
     q('UPDATE products SET stock=stock-? WHERE id=?',[$qty,$pid]); }
   else{ $price=$cost=(float)$_POST['rate'][$i]; if($price<=0)throw new Exception('Enter the purchase rate');
     q('UPDATE products SET cost=(stock*cost+?)/(stock+?), stock=stock+? WHERE id=?',[$qty*$cost,$qty,$qty,$pid]); }
   q('INSERT INTO items(doc_id,product_id,qty,price,cost) VALUES(?,?,?,?,?)',[$doc,$pid,$qty,$price,$cost]); $total+=$qty*$price; }
  if(!$total)throw new Exception('Add at least one product');
  q('UPDATE docs SET total=? WHERE id=?',[$total,$doc]); $db->commit(); header("Location: invoice.php?id=$doc"); exit;
 }catch(Exception $x){$db->rollBack();$msg=$x->getMessage();}
}
head($type==='sale'?'New sale':'New purchase'); if($msg)echo '<p class=msg>'.e($msg).'</p>';
$party=$type==='sale'?'customers':'suppliers';
echo '<form method="post" class="card">'.token().'<label>'.($type==='sale'?'Customer':'Supplier').'<select name="party" required>'.options($party).'</select></label><div id="lines"><p class="row"><select name="product[]" aria-label="Product">'.options('products').'</select><input name="qty[]" type="number" min="1" placeholder="Qty">';
if($type==='purchase')echo '<input name="rate[]" type="number" step="0.01" min="0.01" placeholder="Rate">';
echo '</p></div><button type="button" class="btn" onclick="lines.append(lines.firstElementChild.cloneNode(true))">Add item</button> <button class="btn">Save invoice</button></form>';
$prices = q('SELECT id, price FROM products')->fetchAll(PDO::FETCH_KEY_PAIR);
echo '<div class="card"><h2 id="live">Total: Rs 0</h2></div>';
echo '<script>
const prices = '.json_encode($prices).';
function total() {
  let sum = 0;
  document.querySelectorAll("#lines p").forEach(function (p) {
    const id = p.querySelector("select").value;
    const qty = Number(p.querySelector("[name=\'qty[]\']").value);
    const rate = p.querySelector("[name=\'rate[]\']");
    sum += qty * Number(rate ? rate.value : (prices[id] || 0));
  });
  document.getElementById("live").textContent = "Total: Rs " + sum.toLocaleString();
}
document.getElementById("lines").addEventListener("input", total);
document.querySelector("#lines").closest("form").addEventListener("click", total);
</script>';