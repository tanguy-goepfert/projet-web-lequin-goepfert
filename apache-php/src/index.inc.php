<?php

declare(strict_types=1);

require_once 'flight/Flight.php';

Flight::route('/', function() {
    $scores = Flight::db()->query('SELECT pseudo, score FROM scores ORDER BY score DESC, date_partie ASC, id ASC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
    Flight::render('accueil', ['scores' => $scores]);
});


Flight::route('/jeu', function() {
    Flight::render('jeu');
});


Flight::register('db', 'PDO', array(
    'pgsql:host=db;port=5432;dbname=mydb', 'postgres', 'postgres'
));

Flight::route('GET /api/objets', function() {
    $db = Flight::db();
    $id = Flight::request()->query['id'];   // null si l'URL n'a pas de ?id=
    $colonnes = 'id, nom, region, departement, cotation, titre, enigme, indice,
                 description, code, zoom_min, photo, type_objet, depart,
                 id_bloque, indice_bloque, id_suivant, ST_X(geom) AS lon, ST_Y(geom) AS lat';

    if ($id === null) {
        // Pas d'id : on renvoie la liste complète
        $objets = $db->query("SELECT $colonnes FROM objects")->fetchAll(PDO::FETCH_ASSOC);
        Flight::json($objets);
    } else {
        // Un id : on renvoie un seul objet
        $stmt = $db->prepare("SELECT $colonnes FROM objects WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $objet = $stmt->fetch(PDO::FETCH_ASSOC); 

        if ($objet === false) {
            Flight::json(['erreur' => 'Objet introuvable'], 404);
        } else {
            Flight::json($objet);
        }
    }
});

Flight::route('/test-db', function () {
    $host = 'db';
    $port = 5432;
    $dbname = 'mydb';
    $user = 'postgres';
    $pass = 'postgres';

    // Connexion BDD
    $link = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$pass");

    $sql = "SELECT * FROM points";
    $query = pg_query($link, $sql);
    $results = pg_fetch_all($query);
    Flight::json($results);
});

Flight::route('POST /api/scores', function() {
    $data = json_decode(file_get_contents('php://input'), true);
    $pseudo = is_array($data) && is_string($data['pseudo'] ?? null) ? trim($data['pseudo']) : '';
    $score = is_array($data) ? ($data['score'] ?? null) : null;

    if ($pseudo === '' || strlen($pseudo) > 30 || !is_int($score) || $score < 0 || $score > 1000) {
        Flight::json(['erreur' => 'Pseudo ou score invalide'], 400);
        return;
    }

    $stmt = Flight::db()->prepare('INSERT INTO scores (pseudo, score) VALUES (:pseudo, :score)');
    $stmt->execute([':pseudo' => $pseudo, ':score' => $score]);
    Flight::json(['succes' => true], 201);
});

Flight::start();

?>