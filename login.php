<?php
require_once 'includes/db.php'; require_once 'includes/auth.php';
$title='Prijava'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    $s=$pdo->prepare('SELECT * FROM users WHERE email=?'); $s->execute([$email]); $u=$s->fetch();
    if($u && password_verify($password,$u['password_hash'])){ $_SESSION['user']=['id'=>$u['id'],'username'=>$u['username'],'email'=>$u['email'],'role'=>$u['role']]; header('Location: index.php'); exit; }
    else $error='Pogrešan email ili lozinka.';
}
include 'includes/header.php'; ?>
<section class="form-card"><h2>Prijava</h2><?php if(isset($_GET['registered'])): ?><div class="alert ok">Registracija uspješna, sada se prijavi.</div><?php endif; ?><?php if($error): ?><div class="alert error"><?=h($error)?></div><?php endif; ?>
<form method="post" class="form-grid auth-form"><label>Email<input name="email" type="email" required></label><label>Lozinka<input name="password" type="password" required></label><div><button class="btn">Prijavi se</button></div></form><p class="muted">Test admin: admin@lv4.test / admin123</p></section>
<?php include 'includes/footer.php'; ?>
