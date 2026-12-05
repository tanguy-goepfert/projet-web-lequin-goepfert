<?php
// Fonctions du jeu. La progression appartient à la session PHP du navigateur.
function connexion() {
    static $db = null;
    if ($db === null) {
        $db = pg_connect('host=db port=5432 dbname=mydb user=postgres password=postgres');
        if (!$db) { throw new RuntimeException('Base de données indisponible.'); }
    }
    return $db;
}

function lignes($sql, $params = []) {
    $resultat = pg_query_params(connexion(), $sql, $params);
    if ($resultat === false) { throw new RuntimeException('Requête SQL impossible.'); }
    return pg_fetch_all($resultat);
}

function progression() {
    if (!isset($_SESSION['grimpos'])) {
        $_SESSION['grimpos'] = ['trouves' => [], 'codes' => 0, 'visible' => null];
    }
    return $_SESSION['grimpos'];
}

function nombre_codes_requis($n, $total) {
    // Un verrou tous les 3 spots, et un dernier verrou si le total n'est pas multiple de 3.
    return intdiv($n, 3) + (($n === $total && $n % 3 !== 0) ? 1 : 0);
}

function etat_jeu() {
    $p = progression();
    $spots = lignes('SELECT id, nom, region, departement, type_escalade, titre, enigme, indice, description, chiffre, zoom_min, photo, ST_X(geom) AS lon, ST_Y(geom) AS lat FROM spots ORDER BY id');
    $collection = [];
    $suivant = null;
    foreach ($spots as $s) {
        if (in_array((int)$s['id'], $p['trouves'], true)) { $collection[] = $s; }
        elseif ($suivant === null) { $suivant = $s; }
    }
    $total = count($spots);
    $n = count($collection);
    $verrou = $p['codes'] < nombre_codes_requis($n, $total);
    $fini = $n === $total && !$verrou;
    // Ne jamais envoyer les coordonnées ni la réponse de l'énigme active dans cet état.
    $enigme = (!$verrou && !$fini && $suivant) ? array_intersect_key($suivant, array_flip(['id','titre','enigme','indice','zoom_min'])) : null;
    return ['total' => $total, 'nombre' => $n, 'collection' => $collection,
            'enigme' => $enigme, 'verrou' => $verrou, 'fini' => $fini,
            'longueur_code' => $verrou ? ($n - $p['codes'] * 3) : 0];
}

function erreur_jeu($message, $status = 400) {
    Flight::json(['erreur' => $message], $status);
}

function nombre_param($source, $nom) {
    return isset($source[$nom]) && is_numeric($source[$nom]) && is_finite((float)$source[$nom]) ? (float)$source[$nom] : null;
}
