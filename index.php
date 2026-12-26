<?php require 'config.php';
$first = !q('SELECT COUNT(*) FROM users')->fetchColumn(); $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if($first) q("INSERT INTO users(name,email,password,role) VALUES('Admin',?,?,'admin')",[$_POST['email'],password_hash($_POST['password'],PASSWORD_DEFAULT)]);
 $u=q('SELECT * FROM users WHERE email=?',[$_POST['email']])->fetch();
 if($u && password_verify($_POST['password'],$u['password'])){session_regenerate_id(true);$_SESSION['user']=$u;header('Location: dashboard.php');exit;}
 $err='Wrong email or password';
} ?>
<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login</title><link rel="stylesheet" href="style.css">
<div class="login"><form class="card" method="post"><h1>Stockhouse</h1><p><?= $first?'Create the admin account':'Sign in' ?></p><?php if($err) echo "<p class=msg>$err</p>"; echo token(); ?>
<label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="6" required></label><button class="btn">Continue</button></form></div>
