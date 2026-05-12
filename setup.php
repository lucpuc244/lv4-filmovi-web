<?php
$host='localhost'; $user='root'; $pass=''; $db='lv4_filmovi';
try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $schema = file_get_contents(__DIR__.'/schema.sql');
    $pdo->exec($schema);
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);

    $stmt=$pdo->prepare("INSERT IGNORE INTO users(username,email,password_hash,role) VALUES(?,?,?,?)");
    $stmt->execute(['admin','admin@lv4.test',password_hash('admin123', PASSWORD_DEFAULT),'admin']);
    $stmt->execute(['korisnik','korisnik@lv4.test',password_hash('korisnik123', PASSWORD_DEFAULT),'korisnik']);

    $count = (int)$pdo->query('SELECT COUNT(*) FROM films')->fetchColumn();
    if ($count === 0) {
        $csv = fopen(__DIR__.'/public/movies.csv','r');
        fgetcsv($csv);
        $insert=$pdo->prepare("INSERT INTO films(naslov,zanr,godina,trajanje_min,ocjena,reziser,zemlja,poster) VALUES(?,?,?,?,?,?,?,?)");
        while(($r=fgetcsv($csv))!==false){
            if(count($r)<7) continue;
            $slugMap = [
                'Schindler\'s List'=>'schindlers-list',
                'The Lord of the Rings: The Return of the King'=>'lord-of-the-rings-return-of-the-king',
                'One Flew Over the Cuckoo\'s Nest'=>'one-flew-over-the-cuckoos-nest',
                'Star Wars: Episode IV - A New Hope'=>'star-wars-a-new-hope',
                'Terminator 2: Judgment Day'=>'terminator-2-judgment-day',
                'Il Buono, il Brutto, il Cattivo'=>'il-buono-il-brutto-il-cattivo'
            ];
            $slug = $slugMap[$r[0]] ?? strtolower(trim(preg_replace('/[^a-z0-9]+/i','-', iconv('UTF-8','ASCII//TRANSLIT',$r[0])),'-'));
            $poster = file_exists(__DIR__.'/posteri/'.$slug.'.jpg') ? 'posteri/'.$slug.'.jpg' : null;
            $insert->execute([$r[0],$r[1],(int)$r[2],(int)$r[3],(float)$r[4],$r[5],$r[6],$poster]);
        }
        fclose($csv);
    }

    // Popravi putanje postera i ako je baza već ranije napravljena.
    // Bitno: ažurira i stare vrijednosti bez ekstenzije, npr. posteri/schindlers-list.
    $allFilms = $pdo->query('SELECT id,naslov FROM films')->fetchAll();
    $fixStmt = $pdo->prepare('UPDATE films SET poster=? WHERE id=?');
    $specialSlug = [
        'Schindler\'s List'=>'schindlers-list',
        'The Lord of the Rings: The Return of the King'=>'lord-of-the-rings-return-of-the-king',
        'One Flew Over the Cuckoo\'s Nest'=>'one-flew-over-the-cuckoos-nest',
        'Star Wars: Episode IV - A New Hope'=>'star-wars-a-new-hope',
        'Terminator 2: Judgment Day'=>'terminator-2-judgment-day',
        'Il Buono, il Brutto, il Cattivo'=>'il-buono-il-brutto-il-cattivo'
    ];
    foreach($allFilms as $filmRow){
        $slug = $specialSlug[$filmRow['naslov']] ?? strtolower(trim(preg_replace('/[^a-z0-9]+/i','-', iconv('UTF-8','ASCII//TRANSLIT',$filmRow['naslov'])),'-'));
        foreach(['jpg','jpeg','png','webp'] as $ext){
            $file = $slug.'.'.$ext;
            if(file_exists(__DIR__.'/posteri/'.$file)){
                $fixStmt->execute(['posteri/'.$file, $filmRow['id']]);
                break;
            }
        }
    }

    $imgCount=(int)$pdo->query('SELECT COUNT(*) FROM slike')->fetchColumn();
    if($imgCount===0){
        $ins=$pdo->prepare("INSERT INTO slike(naziv_datoteke,opis,putanja,izvor) VALUES(?,?,?,?)");
        foreach(glob(__DIR__.'/posteri/*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $file){
            $base=basename($file);
            $title=ucwords(str_replace('-', ' ', pathinfo($base, PATHINFO_FILENAME)));
            $ins->execute([$base, 'Poster filma '.$title, 'posteri/'.$base, 'lokalno']);
        }
    }
    echo '<h1>Setup gotov ✅</h1><p>Baza, tablice, korisnici, filmovi i slike su ubačeni.</p><p><a href="index.php">Otvori aplikaciju</a></p><p>Admin: admin@lv4.test / admin123<br>Korisnik: korisnik@lv4.test / korisnik123</p>';
} catch(Exception $e){ echo '<h1>Greška</h1><pre>'.htmlspecialchars($e->getMessage()).'</pre>'; }
?>
