<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Les grimpos : accueil</title>

    <link rel="stylesheet" href="https://unpkg.com/ol/ol.css">
    <script src="https://unpkg.com/ol/dist/ol.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/vue"></script>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <header class="barre">

        <a href="/" class="marque">Les Grimpos</a>

        <button id="reset"
                class="secondaire"
                type="button"
                onclick="window.location.reload()">
            Recommencer
        </button>

    </header>

    <div id="plateau">
    
        <div id="jeu">

            <div id="panneau">

                <section class="progression">

                    <h2>Progression</h2>

                    <progress
                        :value="carnet_de_grimpe.length"
                        :max="total_objets || 1"
                        aria-label="Progression du jeu">
                    </progress>

                    <p aria-live="polite">
                        {{ carnet_de_grimpe.length }} /
                        {{ total_objets }} objets ·
                        {{ progression }} %
                    </p>

                </section>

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

                <label>Triche <input type="checkbox" v-model="triche" @change="basculerTriche"></label>

            </div>

            <div id="map"></div>

            <div id="carnet_de_grimpe">

                <h2>Carnet de grimpe</h2>
                <p v-if="carnet_de_grimpe.length == 0">
                    Aucun spot découvert pour le moment.
                </p>

                <ul>

                    <li v-for="objet in carnet_de_grimpe">
                        {{ objet.nom }} - {{ objet.cotation }}
                    </li>

                </ul>

            </div>

            <div id="illustration">
                <img v-if="cur_spot.illustration != ''" :src="'/assets/img/' + cur_spot.illustration" alt="Dernier spot découvert">
                <p>{{ cur_spot.nom }}</p>
                <p>{{ cur_spot.description }}</p>
                <p>{{ cur_spot.departement }}</p>
            </div>
            <div id="illustration">

                <img v-if="cur_spot.illustration != ''"
                    :src="'/assets/img/' + cur_spot.illustration"
                    alt="Dernier spot découvert">

                <div id="infos_illustration">

                    <h2 v-if="cur_spot.nom != ''">{{ cur_spot.nom }}</h2>

                    <p v-if="cur_spot.description != ''">{{ cur_spot.description }}</p>

                    <p v-if="cur_spot.departement != ''">📍 {{ cur_spot.departement }}</p>

                    <p v-if="cur_spot.nom == ''">Aucun spot découvert pour le moment.</p>
                </div>
            </div>
            

            

            <div v-if="victoire"
                class="victoire-fond"
                role="dialog"
                aria-modal="true"
                aria-labelledby="titre-victoire">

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

                    <p>Score : {{ score_final }} / 1000</p>
                    <form v-if="!score_enregistre" @submit.prevent="enregistrerScore">
                        <label for="pseudo">Ton pseudo</label>
                        <input id="pseudo" v-model.trim="pseudo" maxlength="30" required>
                        <button type="submit" :disabled="enregistrement">Enregistrer</button>
                    </form>
                    <p aria-live="polite">{{ message_score }}</p>

                    <button type="button"
                            onclick="window.location.reload()">
                        Rejouer
                    </button>

                    <a href="/">Retour à l’accueil</a>

                </section>

            </div>

        </div>

    </div>

    <script src="assets/js/map.js"></script>

</body>

</html>