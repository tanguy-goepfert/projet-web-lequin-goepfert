// Initialiser la map
var map = new ol.Map({
    target: 'map',
    view: new ol.View({
        center: ol.proj.fromLonLat([2.60, 46.49]),
        zoom: 6,
    }),
});

// Initialiser la couche OSM
var layer = new ol.layer.Tile({
    source: new ol.source.XYZ({
        url: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    })
});


map.addLayer(layer);

// // Ajouter les objets spots à la carte
// Style créé une seule fois par photo
function creerStyle(photo) {
    return new ol.style.Style({
        image: new ol.style.Icon({
            src: '/assets/img/' + photo,
            scale: 0.1,
            anchor: [0.5, 0.5],
        }),
    });
}

var liste_spots = new ol.source.Vector();
map.addLayer(new ol.layer.Vector({ source: liste_spots }));

fetch('/api/objets')
    .then(response => response.json())
    .then(spots => {
        spots.forEach(spot => {
            var feature = new ol.Feature({
                geometry: new ol.geom.Point(ol.proj.fromLonLat([spot.lon, spot.lat])),
                id: spot.id,
                nom: spot.nom,
                photo: spot.photo,
            });

            var style = creerStyle(spot.photo);

            // Une fonction de style est rappelée à chaque changement de zoom
            feature.setStyle(function (feat, resolution) { // Résolution est l'emprise converte par un px sur la carte pour un niveau de zoom
                var zoom = map.getView().getZoomForResolution(resolution); // Conversion pour travailler en niveau de zoom 
                console.log(zoom)

                // Si le zoom est trop faible, on retourne null : rien n'est dessiné
                if (zoom >= spot.zoom_min) {
                    return style;   // assez zoomé : on affiche l'icône
                } else {
                    return null;    // pas assez zoomé : on n'affiche rien
                }
            });
            
            liste_spots.addFeature(feature);
        });
    });


// Détecter l'évenement clic sur la carte.
map.on('click', (event) => {
    map.forEachFeatureAtPixel(event.pixel, (feature) => {
        console.log("clic")
        // this.recuperer(feature);   // on traite l'objet cliqué
        // return true;               // on s'arrête au premier objet trouvé
    });
});