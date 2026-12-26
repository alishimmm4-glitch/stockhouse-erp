<?php require 'config.php';
$all=['products'=>['name','category_id','brand_id','cost','price','reorder_level'],'categories'=>['name'],'brands'=>['name'],'suppliers'=>['name','phone','address'],'customers'=>['name','phone','address'],'expenses'=>['title','amount','spent_on'],'users'=>['name','email','password','role']];
$t=$_GET['t']??'products'; if(!isset($all[$t]))die('Not found'); $f=$all[$t];
need(!in_array($t,['products','customers'])); $can=admin()||$t==='customers'; $msg='';
$id=(int)($_GET['id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!$can){http_response_code(403);die('Not allowed');}
 try{
  if(isset($_POST['delete'])){ if($t==='users'&&$_POST['delete']==$_SESSION['user']['id'])throw new Exception();
   $used=['customers'=>'sale','suppliers'=>'purchase'][$t]??null;
   if($used&&q('SELECT COUNT(*) FROM docs WHERE type=? AND party_id=?',[$used,$_POST['delete']])->fetchColumn())throw new Exception();
   q("DELETE FROM $t WHERE id=?",[$_POST['delete']]); }
  else{ $d=[];foreach($f as $c){$x=trim($_POST[$c]??'');
     if($c==='password'){if($x==='')continue;$x=password_hash($x,PASSWORD_DEFAULT);}
     if(in_array($c,['cost','price','amount','reorder_level'])&&(!is_numeric($x)||$x<0))throw new Exception();
     $d[$c]=$x;}
   if($id)q("UPDATE $t SET ".implode('=?,',array_keys($d))."=? WHERE id=?",[...array_values($d),$id]);
   else q("INSERT INTO $t(".implode(',',array_keys($d)).') VALUES('.rtrim(str_repeat('?,',count($d)),',').')',array_values($d)); }
  header("Location: manage.php?t=$t");exit;
 }catch(Exception $x){$msg='Could not save or delete. Check the values; records already in use cannot be deleted.';}
}
head(ucfirst($t)); if($msg)echo "<p class=msg>$msg</p>";
$row=$id?q("SELECT * FROM $t WHERE id=?",[$id])->fetch():[];
if($can){ echo '<form method="post" class="card row">'.token();
 foreach($f as $c){$val=e($row[$c]??'');echo '<label>'.ucwords(str_replace(['_id','_'],['',' '],$c));
  if($c==='category_id')echo "<select name=$c required>".options('categories',$val).'</select>';
  elseif($c==='brand_id')echo "<select name=$c required>".options('brands',$val).'</select>';
  elseif($c==='role')echo "<select name=role><option value=staff>Staff</option><option value=admin".($val==='admin'?' selected':'').">Admin</option></select>";
  else{$type=['password'=>'password','email'=>'email','spent_on'=>'date'][$c]??'text';if($c==='password')$val='';
   echo "<input type=$type name=$c value=\"$val\"".(in_array($c,['phone','address'])||($c==='password'&&$id)?'':' required').'>';}
  echo '</label>';}
 echo '<button class="btn">'.($id?'Update':'Add').'</button></form>'; }
$s=$_GET['s']??'';
echo '<section class="card"><form class="row"><input type="hidden" name="t" value="'.$t.'"><input name="s" placeholder="Search" value="'.e($s).'"><button class="btn">Search</button></form>';
$name=$t==='expenses'?'title':'name';
$cols=$t==='products'?'p.id,p.name,c.name category,b.name brand,p.price,p.stock'.(admin()?',p.cost':''):'p.id,p.'.implode(',p.',array_diff($f,['password']));
$join=$t==='products'?'JOIN categories c ON c.id=p.category_id JOIN brands b ON b.id=p.brand_id':'';
$rows=q("SELECT $cols FROM $t p $join WHERE p.$name LIKE ? ORDER BY p.id DESC",["%$s%"])->fetchAll();
if($can)foreach($rows as &$r)$r['action']="<a href='manage.php?t=$t&id={$r['id']}'>Edit</a> <form method=post style='display:inline' onsubmit=\"return confirm('Delete?')\">".token()."<button name=delete value={$r['id']}>Delete</button></form>";
table($rows); echo '</section>';
