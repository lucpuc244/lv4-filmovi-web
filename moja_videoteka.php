<?php
require_once 'includes/db.php'; require_once 'includes/auth.php'; require_login();
$title='Moja videoteka';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['remove_id'])){ $s=$pdo->prepare('DELETE FROM zeljeni_filmovi WHERE user_id=? AND film_id=?'); $s->execute([current_user_id(),(int)$_POST['remove_id']]); }
$s=$pdo->prepare('SELECT f.*, z.created_at AS dodano FROM zeljeni_filmovi z JOIN films f ON f.id=z.film_id WHERE z.user_id=? ORDER BY z.created_at DESC'); $s->execute([current_user_id()]); $films=$s->fetchAll();
include 'includes/header.php'; ?>
<section class="panel"><h2>Moja videoteka</h2><div class="table-wrap"><table><thead><tr><th>Poster</th><th>Naslov</th><th>Žanr</th><th>Godina</th><th>Ocjena</th><th>Dodano</th><th>Akcija</th></tr></thead><tbody><?php foreach($films as $f): ?><tr><td><img class="poster-thumb" src="<?=h(poster_src($f['poster'] ?? '', $f['naslov']))?>" alt="<?=h($f['naslov'])?>"></td><td><?=h($f['naslov'])?></td><td><?=h($f['zanr'])?></td><td><?=h($f['godina'])?></td><td><span class="badge">★ <?=h($f['ocjena'])?></span></td><td><?=h($f['dodano'])?></td><td><form method="post"><input type="hidden" name="remove_id" value="<?=h($f['id'])?>"><button class="btn danger small">Ukloni</button></form></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php include 'includes/footer.php'; ?>
