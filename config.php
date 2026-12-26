<?php
session_start();
$db = new PDO('mysql:host=localhost;dbname=stockhouse;charset=utf8mb4', getenv('DB_USER') ?: 'root', getenv('DB_PASS') ?: '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) die('Invalid request');
function q($sql,$p=[]){global $db;$s=$db->prepare($sql);$s->execute($p);return $s;}
function e($v){return htmlspecialchars((string)$v);}
function token(){return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function admin(){return ($_SESSION['user']['role']??'')==='admin';}
function need($adminOnly=false){ if(empty($_SESSION['user'])){header('Location: index.php');exit;} if($adminOnly&&!admin()){http_response_code(403);die('Only admin can open this page');} }
function options($table,$sel=0){$h='<option value="">Select</option>';foreach(q("SELECT id,name FROM $table ORDER BY name") as $r)$h.='<option value="'.$r['id'].'"'.($r['id']==$sel?' selected':'').'>'.e($r['name']).'</option>';return $h;}
function table($rows){ if(!$rows){echo '<p>No records yet.</p>';return;} echo '<table><tr>';foreach(array_keys($rows[0]) as $k)echo '<th>'.e(ucwords(str_replace('_',' ',$k))).'</th>';echo '</tr>';
 foreach($rows as $r){echo '<tr>';foreach($r as $k=>$v)echo '<td>'.($k==='action'?$v:e($v)).'</td>';echo '</tr>';}echo '</table>';}
function head($title){
 echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).'</title><link rel="stylesheet" href="style.css"><script src="advanced.js" defer></script><input type="checkbox" id="menu" aria-label="Menu"><label for="menu" class="burger">&#9776;</label><label for="menu" class="overlay"></label><div class="shell"><nav><div class="brand">Stockhouse</div>';
 $m=['dashboard.php'=>'Dashboard','manage.php?t=products'=>'Products','manage.php?t=customers'=>'Customers','entry.php?type=sale'=>'Sales','reports.php'=>'Reports','best.php'=>'Best selling'];
 if(admin())$m+=['manage.php?t=categories'=>'Categories','manage.php?t=brands'=>'Brands','manage.php?t=suppliers'=>'Suppliers','entry.php?type=purchase'=>'Purchases','adjust.php'=>'Stock adjust','manage.php?t=expenses'=>'Expenses','ledger.php'=>'Udhaar ledger','manage.php?t=users'=>'Users'];
 foreach($m+['logout.php'=>'Log out'] as $u=>$n)echo "<a href=\"$u\">$n</a>";
 echo '</nav><main><header class="topbar"><h1>'.e($title).'</h1></header>';
 echo '<script>document.querySelectorAll(".shell nav a").forEach(function(a){ if(a.href===location.href) a.classList.add("on"); });</script>'; }