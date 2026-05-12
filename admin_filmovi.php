<?php
require_once 'includes/db.php'; require_once 'includes/auth.php'; require_admin();
$title='Admin filmovi'; $error=''; $edit=null;
function validate_film(&$data,&$error){
    $data=['naslov'=>trim($_POST['naslov']??''),'zanr'=>trim($_POST['zanr']??''),'godina'=>(int)($_POST['godina']??0),'trajanje_min'=>(int)($_POST['trajanje_min']??0),'ocjena'=>(float)($_POST['ocjena']??0),'reziser'=>trim($_POST['reziser']??''),'zemlja'=>trim($_POST['zemlja']??''),'poster'=>trim($_POST['poster']??'')];
    if($data['naslov']===''||$data['zanr']===''||$data['reziser']===''||$data['zemlja']==='') $error='Sva tekstualna polja su obavezna.';
    elseif($data['godina']<1888 || $data['godina']>(int)date('Y')+2) $error='Godina nije ispravna.';
    elseif($data['trajanje_min']<1 || $data['trajanje_min']>500) $error='Trajanje mora biti od 1 do 500 minuta.';
    elseif($data['ocjena']<0 || $data['ocjena']>10) $error='Ocjena mora biti od 0 do 10.';
    return $error==='';
}
if(isset($_GET['edit'])){ $s=$pdo->prepare('SELECT * FROM films WHERE id=?'); $s->execute([(int)$_GET['edit']]); $edit=$s->fetch(); }
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(isset($_POST['delete_id'])){ $s=$pdo->prepare('DELETE FROM films WHERE id=?'); $s->execute([(int)$_POST['delete_id']]); header('Location: admin_filmovi.php'); exit; }
    $data=[]; if(validate_film($data,$error)){
        if(!empty($_POST['id'])){ $s=$pdo->prepare('UPDATE films SET naslov=?,zanr=?,godina=?,trajanje_min=?,ocjena=?,reziser=?,zemlja=?,poster=? WHERE id=?'); $s->execute([$data['naslov'],$data['zanr'],$data['godina'],$data['trajanje_min'],$data['ocjena'],$data['reziser'],$data['zemlja'],$data['poster'],(int)$_POST['id']]); }
        else{ $s=$pdo->prepare('INSERT INTO films(naslov,zanr,godina,trajanje_min,ocjena,reziser,zemlja,poster) VALUES(?,?,?,?,?,?,?,?)'); $s->execute([$data['naslov'],$data['zanr'],$data['godina'],$data['trajanje_min'],$data['ocjena'],$data['reziser'],$data['zemlja'],$data['poster']]); }
        header('Location: admin_filmovi.php'); exit;
    }
}
$films=$pdo->query('SELECT * FROM films ORDER BY id DESC')->fetchAll();
include 'includes/header.php'; ?>
<section class="form-card"><h2><?= $edit ? 'Uredi film' : 'Dodaj film' ?></h2><p class="admin-note">Admin forma ima serversku validaciju godine, trajanja i ocjene.</p><?php if($error): ?><div class="alert error"><?=h($error)?></div><?php endif; ?><form method="post" class="form-grid"><input type="hidden" name="id" value="<?=h($edit['id']??'')?>"><label>Naslov<input name="naslov" required value="<?=h($edit['naslov']??'')?>"></label><label>Žanr<input name="zanr" required value="<?=h($edit['zanr']??'')?>"></label><label>Godina<input name="godina" type="number" required value="<?=h($edit['godina']??'')?>"></label><label>Trajanje min<input name="trajanje_min" type="number" required value="<?=h($edit['trajanje_min']??'')?>"></label><label>Ocjena<input name="ocjena" type="number" step="0.1" required value="<?=h($edit['ocjena']??'')?>"></label><label>Režiser<input name="reziser" required value="<?=h($edit['reziser']??'')?>"></label><label>Zemlja<input name="zemlja" required value="<?=h($edit['zemlja']??'')?>"></label><label>Poster putanja<input name="poster" value="<?=h($edit['poster']??'')?>"></label><div><button class="btn">Spremi</button> <a class="btn secondary" href="admin_filmovi.php">Novo</a></div></form></section>
<section class="panel"><h2>Svi filmovi</h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>Naslov</th><th>Godina</th><th>Ocjena</th><th>Akcije</th></tr></thead><tbody><?php foreach($films as $f): ?><tr><td><?=h($f['id'])?></td><td><?=h($f['naslov'])?></td><td><?=h($f['godina'])?></td><td><?=h($f['ocjena'])?></td><td class="actions"><a class="btn small" href="admin_filmovi.php?edit=<?=h($f['id'])?>">Uredi</a><form method="post" onsubmit="return confirm('Obrisati film?')"><input type="hidden" name="delete_id" value="<?=h($f['id'])?>"><button class="btn danger small">Obriši</button></form></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php include 'includes/footer.php'; ?>
