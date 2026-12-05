<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les Grimpos – Le carnet perdu</title>
    <link rel="icon" href="assets/img/icone.jpg">
    <link rel="stylesheet" href="https://unpkg.com/ol/ol.css">
    <script src="https://unpkg.com/ol/dist/ol.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="jeu">
    <header class="barre"><a href="/" class="marque">Les Grimpos</a><span id="progression">Chargement…</span><button id="reset" class="secondaire">Recommencer</button></header>
    <main class="plateau">
        <aside class="panneau">
            <p class="surtitre" id="numero">LE CARNET PERDU</p>
            <h1 id="titre">Chargement…</h1>
            <p id="enigme"></p>
            <button id="voir-indice" class="secondaire" hidden>Afficher un indice</button>
            <p id="indice" class="indice" hidden></p>
            <form id="form-code" hidden>
                <label for="code">Code du cadenas</label>
                <input id="code" type="text" inputmode="numeric" pattern="[0-9]+" maxlength="3" required autocomplete="off" placeholder="000">
                <button>Ouvrir le carnet</button>
            </form>
            <p id="message" role="status" aria-live="polite"></p>
            <section id="decouverte" class="decouverte" hidden>
                <p class="surtitre">SPOT DÉCOUVERT</p>
                <div id="fiche"></div>
                <button id="continuer">Continuer</button>
            </section>
            <details class="carnet" open><summary>Ma collection <span id="compteur"></span></summary><div id="collection"></div></details>
        </aside>
        <section class="cartographie" aria-label="Carte interactive des spots">
            <div class="outils">
                <button id="france" class="secondaire">Vue France</button>
                <label><input id="afficher-collection" type="checkbox" checked> Spots découverts</label>
                <details class="couches"><summary>Couches GeoServer (optionnelles)</summary>
                    <label><input type="checkbox" data-wms="regions"> Régions</label>
                    <label><input type="checkbox" data-wms="departements"> Départements</label>
                    <label><input type="checkbox" data-wms="communes"> Communes</label>
                    <label><input type="checkbox" data-wms="cours_d_eau"> Cours d'eau</label>
                    <small>À publier dans votre GeoServer local.</small>
                </details>
            </div>
            <div id="map" tabindex="0"></div>
            <div class="bas-carte"><span id="zoom">Zoom : –</span><span id="aide-carte">Explore la carte pour trouver un objet caché.</span><span class="legende">● Spot découvert</span></div>
            <p id="message-carte" role="status" hidden></p>
        </section>
    </main>
    <script src="assets/js/map.js"></script>
</body>
</html>
