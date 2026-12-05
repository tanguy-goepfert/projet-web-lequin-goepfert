<?php

declare(strict_types=1);
require_once __DIR__ . '/flight/Flight.php';
require_once __DIR__ . '/jeu.inc.php';
session_start();
header('Cache-Control: no-store');

Flight::route('/', function() { Flight::render('accueil'); });
Flight::route('/jeu', function() { Flight::render('jeu'); });

// État du carnet et énigme active.
Flight::route('GET /api/jeu', function() {
    Flight::json(etat_jeu());
});

// La position n'est envoyée que si la carte est assez zoomée et couvre le spot.
Flight::route('GET /api/objet', function() {
    $etat = etat_jeu();
    $e = $etat['enigme'];
    $zoom = nombre_param($_GET, 'zoom');
    $ouest = nombre_param($_GET, 'ouest');
    $sud = nombre_param($_GET, 'sud');
    $est = nombre_param($_GET, 'est');
    $nord = nombre_param($_GET, 'nord');
    $_SESSION['grimpos']['visible'] = null;
    $objet = null;
    if ($e && $zoom !== null && $zoom >= (int)$e['zoom_min'] && $zoom <= 20 &&
        $ouest !== null && $sud !== null && $est !== null && $nord !== null &&
        $ouest < $est && $sud < $nord && $est - $ouest <= 2 && $nord - $sud <= 2) {
        $r = lignes('SELECT id, ST_X(geom) AS lon, ST_Y(geom) AS lat FROM spots WHERE id = $1 AND ST_Intersects(geom, ST_MakeEnvelope($2, $3, $4, $5, 4326))', [$e['id'], $ouest, $sud, $est, $nord]);
        if ($r) {
            $objet = $r[0];
            $_SESSION['grimpos']['visible'] = (int)$objet['id'];
        }
    }
    Flight::json(['objet' => $objet]);
});

// Seul un objet révélé pour l'énigme active peut être récupéré.
Flight::route('POST /api/collecter', function() {
    $etat = etat_jeu();
    $e = $etat['enigme'];
    $id = nombre_param($_POST, 'id');
    $zoom = nombre_param($_POST, 'zoom');
    if (!$e || $id !== (float)$e['id'] || $_SESSION['grimpos']['visible'] !== (int)$e['id'] || $zoom === null || $zoom < (int)$e['zoom_min'] || $zoom > 20) {
        erreur_jeu('Trouve le mousqueton sur la carte avant de le récupérer.');
        return;
    }
    $_SESSION['grimpos']['trouves'][] = (int)$id;
    $_SESSION['grimpos']['visible'] = null;
    Flight::json(etat_jeu());
});

// Les codes sont constitués des chiffres des spots trouvés, dans l'ordre.
Flight::route('POST /api/code', function() {
    $etat = etat_jeu();
    if (!$etat['verrou']) { erreur_jeu('Aucun cadenas à ouvrir.'); return; }
    $code = '';
    foreach (array_slice($etat['collection'], progression()['codes'] * 3) as $s) { $code .= $s['chiffre']; }
    if (!isset($_POST['code']) || !is_string($_POST['code']) || $_POST['code'] !== $code) {
        erreur_jeu('Code incorrect. Consulte les derniers chiffres dans ton carnet.'); return;
    }
    $_SESSION['grimpos']['codes']++;
    Flight::json(etat_jeu());
});

Flight::route('POST /api/recommencer', function() {
    unset($_SESSION['grimpos']);
    Flight::json(etat_jeu());
});

// Route de test originale conservée.
Flight::route('/test-db', function() { Flight::json(lignes('SELECT * FROM points')); });

Flight::start();
