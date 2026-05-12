<?php
require_once 'includes/db.php'; require_once 'includes/auth.php';
$title='Registracija'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    if(strlen($username)<3) $error='Korisničko ime mora imati barem 3 znaka.';
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)) $error='Email nije ispravan.';
    elseif(strlen($password)<6) $error='Lozinka mora imati barem 6 znakova.';
    else{
        try{ $s=$pdo->prepare('INSERT INTO users(username,email,password_hash,role) VALUES(?,?,?,?)'); $s->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),'korisnik']); header('Location: login.php?registered=1'); exit; }
        catch(PDOException $e){ $error='Korisnik s tim emailom ili imenom već postoji.'; }
    }
}
include 'includes/header.php'; ?>
<section class="form-card"><h2>Registracija</h2><?php if($error): ?><div class="alert error"><?=h($error)?></div><?php endif; ?>
<form method="post" class="form-grid auth-form register-form"><label>Korisničko ime<input name="username" required></label><label>Email<input name="email" type="email" required></label><label>Lozinka<input name="password" type="password" required></label><div><button class="btn">Registriraj se</button></div></form></section>
<?php include 'includes/footer.php'; ?>
