<?php
require_once 'includes/db.php'; require_once 'includes/auth.php';
$title='Galerija'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['image_id'])){
    require_login();
    $image_id=(int)$_POST['image_id']; $rating=(int)($_POST['rating']??0); $komentar=trim($_POST['komentar']??'');
    if($rating<1 || $rating>5){ $msg='Ocjena mora biti od 1 do 5.'; }
    else{
        $s=$pdo->prepare('INSERT INTO ocjene_slika(id_korisnik,id_slika,ocjena,komentar) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE ocjena=VALUES(ocjena), komentar=VALUES(komentar), vrijeme_ocjene=CURRENT_TIMESTAMP');
        $s->execute([current_user_id(),$image_id,$rating,$komentar]); $msg='Ocjena je spremljena.';
    }
}
$sql='SELECT s.*, ROUND(AVG(o.ocjena),2) AS prosjek, COUNT(o.id) AS broj_ocjena FROM slike s LEFT JOIN ocjene_slika o ON o.id_slika=s.id GROUP BY s.id ORDER BY s.id';
$images=$pdo->query($sql)->fetchAll();
$my=[]; if(is_logged_in()){ $st=$pdo->prepare('SELECT id_slika, ocjena, komentar FROM ocjene_slika WHERE id_korisnik=?'); $st->execute([current_user_id()]); foreach($st->fetchAll() as $r){$my[$r['id_slika']]=$r;} }
include 'includes/header.php'; ?>
<section class="panel"><h2>Galerija</h2><?php if($msg): ?><div class="alert ok"><?=h($msg)?></div><?php endif; ?>
<div class="gallery-lv4"><?php foreach($images as $img): ?><article class="poster-card-lv4"><img src="<?=h($img['putanja'])?>" alt="<?=h($img['opis'])?>"><h3><?=h(pathinfo($img['naziv_datoteke'], PATHINFO_FILENAME))?></h3><p><strong>Prosjek:</strong> <?= $img['prosjek'] ? '⭐ '.h($img['prosjek']) : 'Još nema ocjena' ?> <span class="muted">(<?=h($img['broj_ocjena'])?>)</span></p><?php if(is_logged_in()): ?><form method="post"><input type="hidden" name="image_id" value="<?=h($img['id'])?>"><div class="stars"><?php for($i=1;$i<=5;$i++): ?><button type="submit" name="rating" value="<?=$i?>"><?= isset($my[$img['id']]) && $my[$img['id']]['ocjena'] >= $i ? '★' : '☆' ?></button><?php endfor; ?></div><textarea name="komentar" placeholder="Komentar opcionalno" rows="2"><?=h($my[$img['id']]['komentar'] ?? '')?></textarea></form><?php else: ?><a class="btn small login-rate" href="login.php">Prijavi se za ocjenjivanje</a><?php endif; ?></article><?php endforeach; ?></div></section>
<?php include 'includes/footer.php'; ?>
