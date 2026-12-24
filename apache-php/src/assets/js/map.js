
// // Ajouter les objets objects à la carte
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

Vue.createApp({
    // Données : CARNET DE GRIMPE
    data() {
        return {
        carnet_de_grimpe: [], // liste des objets récupérés
        };
    },

    // Construction de la page
    mounted() {
        // Initialiser la map
        this.map = new ol.Map({
            target: 'map',
            view: new ol.View({
                center: ol.proj.fromLonLat([2.60, 46.49]),
                zoom: 6,
            }),
        });

        // Initialiser la couche OSM
        this.layer = new ol.layer.Tile({
            source: new ol.source.XYZ({
                url: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            })
        });

        this.map.addLayer(this.layer);

        // Couche des objets
        this.liste_objects = new ol.source.Vector();
        this.map.addLayer(new ol.layer.Vector({ source: this.liste_objects }));

        this.chargerObjects();

        // Afficher les indications du premier objet
   

        // Clic sur la carte : fonction fléchée pour que "this" reste l'application
        this.map.on('click', (event) => {
            this.map.forEachFeatureAtPixel(event.pixel, (feature) => {
                console.log("Click")
                this.recuperer(feature);
                return true;      // on s'arrête au premier objet trouvé
            });
        });
    },

    // Methodes
    methods: {
        // Charge les objets depuis l'API et crée les marqueurs
        chargerObjects() {
            fetch('/api/objets')
                .then(response => response.json())
                .then(objects => {
                    objects.forEach(spot => {
                        var feature = new ol.Feature({ // récupération des attributs de la BDD
                            geometry: new ol.geom.Point(ol.proj.fromLonLat([spot.lon, spot.lat])),
                            id: spot.id,
                            nom: spot.nom,
                            photo: spot.photo,
                            type_objet: spot.type_objet,
                            id_bloque: spot.id_bloque,
                            indice_bloque: spot.indice_bloque,
                            indice: spot.indice,
                        });
                        console.log(feature.get('id_bloque'))
                        var style = creerStyle(spot.photo);
                        feature.setStyle((feat, resolution) => {
                            var zoom = this.map.getView().getZoomForResolution(resolution);
                            return zoom >= spot.zoom_min ? style : null;
                        });
                        this.liste_objects.addFeature(feature);
                    });
                });
        },
        // Vérifie si l'objet nécessaire est dans le carnet de grimpe
        debloquerObjet(feature) {
            var id_bloque = feature.get('id_bloque');

            return this.carnet_de_grimpe.some(objet =>
                String(objet.id) === String(id_bloque)
            );
        },
        // Action au clic sur un objet récupérable
        recuperer(feature) {
            // 1. on teste la possibiliter de récupérer
            var list_id = feature.get('id_bloque')
            console.log(list_id)
            for (const id of list_id) {
                console.log('ici',id)
                if (id == '' || this.debloquerObjet(feature)) {
                    console.log('OK')
                    // 2. on ajoute l'objet à la liste : Vue met l'carnet_de_grimpe à jour tout seul
                    this.carnet_de_grimpe.push({
                        id: feature.get('id'),
                        nom: feature.get('nom'),
                        photo: feature.get('photo'),
                    });
                    // 3. on le retire de la carte
                    this.liste_objects.removeFeature(feature);
                } else {
                    alert(feature.get('indice_bloque'));
                }
            }
            
        },
    },
}).mount('#jeu');