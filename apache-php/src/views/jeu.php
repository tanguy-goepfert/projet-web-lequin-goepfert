<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les grimpos : accueil</title>

    <!-- Librairie OpenLayers -->
    <link rel="stylesheet" href="https://unpkg.com/ol/ol.css">
    <script src="https://unpkg.com/ol/dist/ol.js"></script>
     <!-- Vue.js -->
    <script src="https://cdn.jsdelivr.net/npm/vue"></script>
     <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>
<body>
    <header class="barre"><a href="/" class="marque">Les Grimpos</a><span id="progression">Chargement…</span><button id="reset" class="secondaire">Recommencer</button></header>
    
    <div id="jeu">
        <!-- Panneau d'indications -->
        <div id="panneau">
            <div id="indications">
                <h2>Indications</h2>
            </div>
            <!-- carnet_de_grimpe -->
            <div id="carnet_de_grimpe">
                <h2>Carnet de grimpe</h2>
                <p v-if="carnet_de_grimpe.length == 0">Aucun spot découvert pour le moment.</p>
                <ul>
                    <li v-for="objet in carnet_de_grimpe">
                        <img :src="'/assets/images/' + objet.photo" width="40">
                        {{ objet.nom }}
                    </li>
                </ul>
            </div>
        </div>

        <!-- Carte -->
        <div id="map"></div>
    </div>

    <script src="assets/js/map.js"></script>
</body>
</html>