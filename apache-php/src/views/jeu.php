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
    <h1>MAAAAAAP</h1>
    <div id="jeu">
        <!-- Carte -->
        <div id="map"></div>
        <!-- Inventaire -->
        <div id="inventaire">
            <h2>Inventaire</h2>
            <p v-if="inventaire.length == 0">Inventaire vide</p>
            <ul>
                <li v-for="objet in inventaire">
                    <img :src="'/assets/images/' + objet.photo" width="40">
                    {{ objet.nom }}
                </li>
            </ul>
        </div>
    </div>

    <script src="assets/js/map.js"></script>
</body>
</html>