// Ajouter les objets à la carte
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
            indication: null,
            afficher_code: false,
            code: null,
            carnet_de_grimpe: [],
            triche: false,
            cur_spot : { nom: '', illustration: '', description: '', departement: '' },
            total_objets: 0,
            pseudo: '',
            debut_partie: null,
            utilisations_triche: 0,
            erreurs_code: 0,
            score_final: 0,
            score_enregistre: false,
            enregistrement: false,
            message_score: '', 
        };
    },

    // Calcul automatique de la progression et de la victoire
    computed: {

        // Calcule le pourcentage d'objets récupérés
        progression() {

            // Évite une division par zéro
            if (this.total_objets === 0) return 0;

            return Math.round(
                100 * this.carnet_de_grimpe.length / this.total_objets
            );
        },

        // Vérifie si tous les objets ont été récupérés
        victoire() {
            return this.total_objets > 0 &&
                this.carnet_de_grimpe.length === this.total_objets;
        },
    },

    watch: {
        victoire(gagne) {
            if (gagne) {
                const secondes = Math.floor((Date.now() - this.debut_partie) / 1000);
                this.score_final = Math.max(0, 1000 - secondes - 50 * this.utilisations_triche - 10 * this.erreurs_code);
            }
        },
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
        this.couche_objets = new ol.source.Vector();

        this.map.addLayer(new ol.layer.Vector({
            source: this.couche_objets
        }));

        this.chargerObjects();

        // Clic sur la carte
        this.map.on('click', (event) => {
            this.map.forEachFeatureAtPixel(event.pixel, (feature) => {
                console.log("Click");
                this.recuperer(feature);
                return true;
            });
        });

        // Triche
        this.couche_carte_chaleur = new ol.layer.Tile({
            source: new ol.source.TileWMS({
                url: 'http://localhost:8080/geoserver/wms',
                params: { 'LAYERS': 'projet_web_tanguy_nico:objects', 'TILED': true },
            }),
            visible: false,           // cachée au démarrage
        });
        this.map.addLayer(this.couche_carte_chaleur);
        console.log("la carte de chameur a été ajoutée")
    },

    // Methodes
    methods: {

        // Charge les objets depuis l'API et crée les marqueurs
        chargerObjects() {

            fetch('/api/objets')
                .then(response => response.json())
                .then(objects => {

                    // Les objets de type "code" ne sont pas comptabilisés
                    this.total_objets = objects.filter(object =>
                        ['recuperable', 'bloque_objet', 'bloque_code']
                            .includes(object.type_objet)
                    ).length;

                    objects.forEach(object => {

                        // Récupération des attributs de la BDD
                        var feature = new ol.Feature({
                            geometry: new ol.geom.Point(
                                ol.proj.fromLonLat([object.lon, object.lat])
                            ),
                            id: object.id,
                            nom: object.nom,
                            photo: object.photo,
                            type_objet: object.type_objet,
                            id_bloque: object.id_bloque,
                            indice_bloque: object.indice_bloque,
                            indice: object.indice,
                            id_suivant: object.id_suivant,
                            code: object.code,
                            cotation: object.cotation,
                            description: object.description,
                            departement: object.departement,
                        });

                        console.log(feature.get('id_bloque'));

                        var style = creerStyle(object.photo);

                        feature.setStyle((feat, resolution) => {

                            var zoom = this.map.getView()
                                .getZoomForResolution(resolution);

                            return zoom >= object.zoom_min ? style : null;
                        });

                        this.couche_objets.addFeature(feature);
                    });

                    // au moins un objet avant d'afficher les indications
                    if (objects.length > 0) {
                        this.debut_partie = Date.now();
                        this.afficheIndications(objects[0].id);
                    }
                });
        },

        // Affiche indications
        afficheIndications(id) {

            // Si le jeu est terminé, il n'y a plus besoin d'afficher de nouvelles indications
            if (this.victoire || !id) {
                this.indication = null;
                this.afficher_code = false;
                return;
            }

            fetch('/api/objets?id=' + id)
                .then(response => response.json())
                .then(object => {

                    // Afficher les indications uniquement si le jeu n'est pas terminé
                    if (!this.victoire) {
                        this.indication = object;
                    }
                });
        },

        // Vérifie si l'objet nécessaire est dans le carnet de grimpe
        debloquerObjet(feature) {

            var id_bloque = feature.get('id_bloque');

            return this.carnet_de_grimpe.some(objet =>
                String(objet.id) === String(id_bloque)
            );
        },

        // Action au clic sur un objet
        recuperer(feature) {

            // Empêcher de récupérer des objets lorsque le jeu est terminé
            if (this.victoire) return;

            console.log('Récuperer :', feature);

            var id = feature.get('id_bloque');

            // Vérifier le type de l'objet avant de le récupérer
            if (feature.get('type_objet') == 'recuperable' ||
                (feature.get('type_objet') == 'bloque_objet' &&
                this.debloquerObjet(feature))) {

                console.log('Recupérable');

                // 1. On ajoute l'objet au carnet de grimpe
                // La progression se met automatiquement à jour
                this.carnet_de_grimpe.push({
                    id: feature.get('id'),
                    nom: feature.get('nom'),
                    cotation: feature.get('cotation'),
                });

                // 2. On l'affiche dans illustration
                this.cur_spot.illustration = feature.get('photo')
                this.cur_spot.description = feature.get('description')
                this.cur_spot.nom = feature.get('nom')
                this.cur_spot.departement = feature.get('departement')

                // 3. On retire l'objet de la carte
                this.couche_objets.removeFeature(feature);

                // 4. On actualise le panneau indications
                this.afficheIndications(feature.get('id_suivant'));

            // Si l'objet est bloqué par un code
            } else if (feature.get('type_objet') == 'bloque_code') {

                alert(feature.get('indice_bloque'));

                // On propose la saisie d'un code
                this.afficher_code = true;

            // Si c'est un objet qui affiche un code
            } else if (feature.get('type_objet') == 'code') {

                // Vérifier que l'objet nécessaire a été récupéré
                if (id && !this.debloquerObjet(feature)) {
                    alert(feature.get('indice_bloque'));
                    return;
                }

                var code = feature.get('code');

                alert("Le code de ta carte est : " + code);

            } else {

                // Si l'objet est toujours bloqué
                alert(feature.get('indice_bloque'));
            }
        },

        // Vérifier code
        verifierCode(id) {

            // Empêcher la validation d'un code lorsque le jeu est terminé
            if (this.victoire) return;

            console.log("Vérifier code");
            console.log(this.code);

            fetch('/api/objets?id=' + id)
                .then(response => response.json())
                .then(object => {

                    var vrai_code = object.code;

                    console.log(vrai_code);
                    console.log(this.code);

                    // Si le code est bon
                    if (this.code == vrai_code) {

                        console.log("Bon code");

                        // Récupérer le van et non la carte bleue
                        var feature = this.getFeature(2);

                        if (!feature) return;

                        console.log("id ", id);

                        // On ajoute le van au carnet de grimpe
                        // La progression se met automatiquement à jour
                        this.carnet_de_grimpe.push({
                            id: 2,
                            nom: 'Van',
                            photo: 'van.jpg',
                        });

                        // On le supprime de la carte
                        this.couche_objets.removeFeature(feature);

                        // Masquer et réinitialiser le formulaire
                        this.afficher_code = false;
                        this.code = null;

                        // On affiche les indications des Calanques
                        this.afficheIndications(
                            feature.get('id_suivant')
                        );

                    } else {

                        this.erreurs_code++;
                        alert("Le code n'est pas bon.");
                    }
                });
        },

        // Accéder à une feature de la carte
        getFeature(id) {

            return this.couche_objets.getFeatures().find(feature =>
                String(feature.get('id')) === String(id)
            );
        },

        // Basculer en mode triche
        async enregistrerScore() {
            if (!this.victoire || this.score_enregistre || this.enregistrement) return;
            const pseudo = this.pseudo.trim();
            if (!pseudo) return;
            this.enregistrement = true;
            this.message_score = '';
            try {
                const reponse = await fetch('/api/scores', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({pseudo: pseudo, score: this.score_final}),
                });
                if (!reponse.ok) throw new Error('Erreur');
                this.score_enregistre = true;
                this.message_score = 'Score enregistré !';
            } catch (erreur) {
                this.message_score = 'Impossible d’enregistrer le score. Réessaie.';
            } finally {
                this.enregistrement = false;
            }
        },

        basculerTriche() {
            if (this.triche) this.utilisations_triche++;
            console.log("Triche en cours")
            this.couche_carte_chaleur.setVisible(this.triche);
        },
    },
}).mount('#plateau');