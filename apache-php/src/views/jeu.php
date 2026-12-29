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

    <header class="barre">

        <a href="/" class="marque">Les Grimpos</a>

        <!-- Le rechargement de la page réinitialise la partie -->
        <button id="reset"
                class="secondaire"
                type="button"
                onclick="window.location.reload()">
            Recommencer
        </button>

    </header>

    <div id="plateau">
    
        <div id="jeu">

            <!-- Panneau d'indications -->
            <div id="panneau">

                <!-- Barre de progression du joueur -->
                <section class="progression">

                    <h2>Progression</h2>

                    <!-- value : nombre d'objets récupérés -->
                    <!-- max : nombre total d'objets à récupérer -->
                    <progress
                        :value="carnet_de_grimpe.length"
                        :max="total_objets || 1"
                        aria-label="Progression du jeu">
                    </progress>

                    <!-- Affichage du nombre d'objets et du pourcentage -->
                    <p aria-live="polite">
                        {{ carnet_de_grimpe.length }} /
                        {{ total_objets }} objets ·
                        {{ progression }} %
                    </p>

                </section>

                <!-- Masquer les indications en cas de victoire -->
                <div id="indications" v-if="!victoire">

                    <h2>Indications</h2>

                    <div v-if="indication">
                        <h3>{{ indication.titre }}</h3>
                        <p>{{ indication.enigme }}</p>
                        <p>{{ indication.indice }}</p>
                    </div>

                    <p v-else>Aucune indication</p>

                    <form v-if="afficher_code"
                        class="saisie-code"
                        @submit.prevent="verifierCode(6)">

                        <h3>Entrer le code de la carte bleue :</h3>

                        <input type="password"
                            name="password"
                            v-model="code"
                            maxlength="4">

                        <button>Valider</button>

                    </form>

                </div>

                <!-- Case de triche -->
                <label>Triche <input type="checkbox" v-model="triche" @change="basculerTriche"></label>

            </div>

            <!-- Carte -->
            <div id="map"></div>

            <!-- Carnet de grimpe -->
            <div id="carnet_de_grimpe">

                <h2>Carnet de grimpe</h2>
                <p v-if="carnet_de_grimpe.length == 0">
                    Aucun spot découvert pour le moment.
                </p>

                <ul>

                    <li v-for="objet in carnet_de_grimpe">
                        <!-- <img :src="'/assets/img/' + objet.photo"
                                width="40"> -->
                        {{ objet.nom }} - {{ objet.cotation }}
                    </li>

                </ul>

            </div>

            <!-- Illustrations -->
            <div id="illustration">
                <!-- afficher le dernier spot découvert -->
                <img v-if="cur_spot.illustration != ''" :src="'/assets/img/' + cur_spot.illustration" alt="Dernier spot découvert">
                <p>{{ cur_spot.nom }}</p>
                <p>{{ cur_spot.description }}</p>
                <p>{{ cur_spot.departement }}</p>
            </div>
            <!-- Illustrations -->
            <div id="illustration">

                <!-- Image du dernier spot découvert -->
                <img v-if="cur_spot.illustration != ''"
                    :src="'/assets/img/' + cur_spot.illustration"
                    alt="Dernier spot découvert">

                <!-- Informations du spot -->
                <div id="infos_illustration">

                    <h2 v-if="cur_spot.nom != ''">{{ cur_spot.nom }}</h2>

                    <p v-if="cur_spot.description != ''">{{ cur_spot.description }}</p>

                    <p v-if="cur_spot.departement != ''">📍 {{ cur_spot.departement }}</p>

                    <p v-if="cur_spot.nom == ''">Aucun spot découvert pour le moment.</p>
                </div>
            </div>
            

            

            <!-- Ecran de victoire -->
            <!-- Il apparaît uniquement lorsque victoire vaut true -->
            <div v-if="victoire"
                class="victoire-fond"
                role="dialog"
                aria-modal="true"
                aria-labelledby="titre-victoire">

                <!-- Fenêtre centrale de victoire -->
                <section class="victoire-carte">

                    <p class="victoire-label">
                        LES GRIMPOS · 100 %
                    </p>

                    <h2 id="titre-victoire">
                        Bravo, grimpeur !
                    </h2>

                    <p>
                        Tu as terminé ton aventure et récupéré
                        les {{ total_objets }} objets du parcours.
                    </p>

                    <!-- Bouton permettant de recommencer le jeu -->
                    <button type="button"
                            onclick="window.location.reload()">
                        Rejouer
                    </button>

                    <!-- Lien permettant de retourner à l'accueil -->
                    <a href="/">Retour à l’accueil</a>

                </section>

            </div>

        </div>

    </div>

    <script src="assets/js/map.js"></script>

</body>

</html>