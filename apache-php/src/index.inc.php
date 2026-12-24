<?php

declare(strict_types=1);

require_once 'flight/Flight.php';

Flight::route('/', function() {
    Flight::render('accueil');
});


Flight::route('/jeu', function() {
    Flight::render('jeu');
});


Flight::register('db', 'PDO', array(
    'pgsql:host=db;port=5432;dbname=mydb', 'postgres', 'postgres'
));

Flight::route('GET /api/objets', function() {
    $db = Flight::db();
    $sql = 'SELECT id, nom, region, departement, type_escalade, titre, enigme, indice, description, chiffre, zoom_min, photo, type_objet, depart, id_bloque, indice_bloque, ST_X(geom) AS lon, ST_Y(geom) AS lat
                   
            FROM objects';
    $objects = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    Flight::json($objects);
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

Flight::start();

?>