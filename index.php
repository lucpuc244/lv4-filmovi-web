<?php
require_once 'includes/db.php'; require_once 'includes/auth.php';
$title='Filmovi'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_film_id'])){
    require_login();
    $film_id=(int)$_POST['add_film_id'];
    $film=$pdo->prepare('SELECT ocjena,naslov FROM films WHERE id=?'); $film->execute([$film_id]); $f=$film->fetch();
    if($f){
        try{ $s=$pdo->prepare('INSERT INTO zeljeni_filmovi(user_id,film_id) VALUES(?,?)'); $s->execute([current_user_id(),$film_id]);
            $msg = ((float)$f['ocjena'] < 5.0) ? 'Film je dodan, ali ima nisku prosječnu ocjenu.' : 'Film je dodan u tvoju osobnu videoteku.';
        } catch(PDOException $e){ $msg='Film je već u tvojoj videoteci.'; }
    }
}
$where=[]; $params=[];
if(!empty($_GET['q'])){ $where[]='naslov LIKE ?'; $params[]='%'.$_GET['q'].'%'; }
if(!empty($_GET['zanr'])){ $where[]='zanr LIKE ?'; $params[]='%'.$_GET['zanr'].'%'; }
if(!empty($_GET['godina'])){ $where[]='godina = ?'; $params[]=(int)$_GET['godina']; }
if(!empty($_GET['zemlja'])){ $where[]='zemlja LIKE ?'; $params[]='%'.$_GET['zemlja'].'%'; }
$order='id ASC';
$allowed=['godina_desc'=>'godina DESC','godina_asc'=>'godina ASC','ocjena_desc'=>'ocjena DESC','ocjena_asc'=>'ocjena ASC','naslov_asc'=>'naslov ASC'];
if(isset($_GET['sort'],$allowed[$_GET['sort']])) $order=$allowed[$_GET['sort']];
$sql='SELECT * FROM films'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY '.$order;
$stmt=$pdo->prepare($sql); $stmt->execute($params); $films=$stmt->fetchAll();
$genres=$pdo->query('SELECT DISTINCT zanr FROM films ORDER BY zanr')->fetchAll(PDO::FETCH_COLUMN);
$addedFilms=[];
if(is_logged_in()){
    $af=$pdo->prepare('SELECT film_id FROM zeljeni_filmovi WHERE user_id=?');
    $af->execute([current_user_id()]);
    $addedFilms=array_flip($af->fetchAll(PDO::FETCH_COLUMN));
}
include 'includes/header.php'; ?>
<section class="panel"><div class="top-row"><div><h2>Filmovi</h2></div><?php if(is_admin()): ?><a class="btn" href="admin_filmovi.php">Dodaj/uredi filmove</a><?php endif; ?></div>
<?php if($msg): ?><div class="alert <?=str_contains($msg,'nisku')?'warn':'ok'?>"><?=h($msg)?></div><?php endif; ?>
<form method="get" class="filters"><input name="q" placeholder="Pretraži naslov" value="<?=h($_GET['q']??'')?>"><select name="zanr"><option value="">Svi žanrovi</option><?php foreach($genres as $g): ?><option value="<?=h($g)?>" <?=($_GET['zanr']??'')===$g?'selected':''?>><?=h($g)?></option><?php endforeach; ?></select><input name="godina" type="number" placeholder="Godina" value="<?=h($_GET['godina']??'')?>"><input name="zemlja" placeholder="Zemlja" value="<?=h($_GET['zemlja']??'')?>"><select name="sort"><option value="">Sort</option><option value="godina_desc">Godina ↓</option><option value="godina_asc">Godina ↑</option><option value="ocjena_desc">Ocjena ↓</option><option value="ocjena_asc">Ocjena ↑</option><option value="naslov_asc">Naslov A-Z</option></select><button class="btn">Primijeni</button><a class="btn secondary" href="index.php">Reset</a></form>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Poster</th><th>Naslov</th><th>Žanr</th><th>Godina</th><th>Trajanje</th><th>Ocjena</th><th>Režiser</th><th>Zemlja</th><th>Akcija</th></tr></thead><tbody>
<?php foreach($films as $film): ?><tr class="<?=$film['ocjena']<5?'low-rating':''?>"><td><?=h($film['id'])?></td><td><img class="poster-thumb" src="<?=h(poster_src($film['poster'] ?? '', $film['naslov']))?>" alt="<?=h($film['naslov'])?>"></td><td><?=h($film['naslov'])?></td><td><?=h($film['zanr'])?></td><td><?=h($film['godina'])?></td><td><?=h($film['trajanje_min'])?> min</td><td><span class="badge">⭐ <?=h($film['ocjena'])?></span></td><td><?=h($film['reziser'])?></td><td><?=h($film['zemlja'])?></td><td><?php if(is_logged_in()): ?><?php if(isset($addedFilms[$film['id']])): ?><span class="added-pill">● Dodano</span><?php else: ?><form method="post" class="inline-form"><input type="hidden" name="add_film_id" value="<?=h($film['id'])?>"><button class="btn small">Želim gledati</button></form><?php endif; ?><?php else: ?><a class="btn small" href="login.php">Prijavi se</a><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<?php include 'includes/footer.php'; ?>
