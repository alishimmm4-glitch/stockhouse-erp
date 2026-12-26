<?php require 'config.php';
$first = !q('SELECT COUNT(*) FROM users')->fetchColumn(); $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if($first) q("INSERT INTO users(name,email,password,role) VALUES('Admin',?,?,'admin')",[$_POST['email'],password_hash($_POST['password'],PASSWORD_DEFAULT)]);
 $u=q('SELECT * FROM users WHERE email=?',[$_POST['email']])->fetch();
 if($u && password_verify($_POST['password'],$u['password'])){session_regenerate_id(true);$_SESSION['user']=$u;header('Location: dashboard.php');exit;}
 $err='Wrong email or password';
} ?>
<!doctype html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login</title>
<link rel="stylesheet" href="style.css">

<div class="login">
  <form class="card" method="post">
    <h1>Stockhouse</h1>
    <p><?= $first ? 'Create the admin account' : 'Sign in' ?></p>
    <?php if($err) echo "<p class=msg>$err</p>"; echo token(); ?>

    <label>Email<input type="email" name="email" required></label>

    <label for="pass">Password</label>
    <div style="position:relative;margin-top:-10px">
      <input type="password" id="pass" name="password" minlength="6" required style="padding-right:52px">
      <button type="button" id="eye" aria-label="Show password" aria-pressed="false"
        style="position:absolute;right:2px;top:1px;width:44px;height:44px;display:grid;place-items:center;border:0;background:none;cursor:pointer;color:#53635E">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
          <circle cx="12" cy="12" r="3"/>
          <path id="slash" d="M4 4l16 16" style="display:none"/>
        </svg>
      </button>
    </div>

    <button class="btn">Continue</button>
  </form>
</div>

<script>
document.getElementById('eye').addEventListener('click', function () {
  const input = document.getElementById('pass');
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  document.getElementById('slash').style.display = show ? 'inline' : 'none';
  this.setAttribute('aria-pressed', show);
});
</script>