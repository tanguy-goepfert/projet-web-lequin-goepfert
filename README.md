# Les Grimpos

## Présentation du projet

Les Grimpos est un escape game géographique sur le thème de l’escalade. Le joueur parcourt une carte de France à la recherche d’objets et de sites d’escalade. Il doit résoudre les énigmes, récupérer les objets dans son carnet de grimpe et débloquer les étapes suivantes pour terminer son aventure à Ailefroide.

Les objets apparaissent à partir du niveau de zoom 12. Une barre de progression indique l’avancement de la partie. Le mode triche permet d’afficher une carte de chaleur lorsque le service GeoServer est configuré. Le joueur peut recommencer la partie à tout moment.

## Installation et lancement

Prérequis : Docker et Docker Compose, ainsi qu’une connexion Internet pour les tuiles OpenStreetMap et les bibliothèques chargées depuis les CDN.

Avant le premier lancement, vérifier le fichier `docker-compose.yml`. Dans la version actuelle, le montage de `./db/init.sql` vers `/docker-entrypoint-initdb.d/01-init.sql` doit être retiré, car ce fichier n’est plus fourni. Le script `db/jeu.sql` initialise à lui seul PostGIS et les objets.

Depuis la racine du projet :

```bash
docker compose up -d --build
```

Ouvrir http://localhost:1236 puis cliquer sur JOUER. Les autres interfaces sont pgAdmin (http://localhost:5050) et GeoServer (http://localhost:8080/geoserver).

Pour vérifier l’initialisation :

```bash
docker compose logs db
docker compose ps
```

Pour arrêter les services :

```bash
docker compose down
```

Pour réimporter les objets dans une base existante, depuis PowerShell :

```powershell
Get-Content -Raw db/jeu.sql | docker compose exec -T db psql -v ON_ERROR_STOP=1 -U postgres -d mydb
```

Cette commande recrée la table `objects` et remplace son contenu. Ne pas supprimer les volumes Docker sans sauvegarde.

## Choix techniques

### Base de données

PostgreSQL avec PostGIS permet de stocker les informations et la position des objets dans une seule table `objects`. Chaque objet possède un identifiant unique, un type, des indices, une image, un zoom minimal et une géométrie `Point` en EPSG:4326. Les champs `id_bloque` et `id_suivant` représentent les dépendances et l’enchaînement du parcours. Une table unique évite les jointures pour ce jeu de petite taille.

### API

L’API est développée en PHP avec FlightPHP et utilise PDO pour interroger PostgreSQL. Les réponses sont au format JSON. Les fonctions PostGIS `ST_X` et `ST_Y` renvoient respectivement la longitude et la latitude, directement exploitables par OpenLayers. La recherche par identifiant utilise une requête préparée.

| Route | Fonction |
| --- | --- |
| `GET /api/objets` | Renvoie actuellement tous les objets |
| `GET /api/objets?id=N` | Renvoie l’objet d’identifiant N, ou une erreur 404 |

### Interface web

OpenLayers a été choisi pour gérer les marqueurs, les projections, les niveaux de zoom et les couches WMS dans une même bibliothèque. Le fond cartographique provient d’OpenStreetMap. Vue.js permet d’actualiser le carnet, les indices, les illustrations et la progression sans recharger la page. La carte est créée dans le hook `mounted` et les objets sont chargés avec `fetch`.

Les quatre types d’objets sont `recuperable`, `code`, `bloque_objet` et `bloque_code`. Le carnet sert à vérifier les dépendances. Les objets récupérés sont retirés de la carte. La carte bleue fournit un code et ne compte pas dans les cinq objets nécessaires à la victoire.

### GeoServer et mode triche

Le mode triche utilise une couche WMS dont la visibilité est contrôlée par une case à cocher. Pour la configurer sur une nouvelle installation, créer le workspace `projet_web_tanguy_nico`, connecter un magasin PostGIS à l’hôte `db`, port `5432`, base `mydb`, utilisateur `postgres`, mot de passe `postgres` (identifiants locaux de développement), puis publier la table `objects`.

Le modèle de style `data/style_heatmap.txt` doit être adapté avant publication : retirer le paramètre de pondération `pop2000` (absent de la table) et remplacer `the_geom` par `geom`. Associer le style HeatMap à la couche publiée et vérifier son rendu dans GeoServer, puis dans le jeu. Le workspace exporté n’est pas encore fourni dans cette version.

## Solutions des énigmes

Toutes les positions sont exprimées en latitude et longitude décimales. Zoom minimal : 12.

| Ordre | Objet | Latitude | Longitude | Solution |
| --- | --- | ---: | ---: | --- |
| 1 | Fontainebleau | 48.4104619 | 2.5062947 | Récupérer le premier spot |
| 2 | Van | 48.850 | 2.600 | Cliquer sur le van pour obtenir l’indice de la carte bleue |
| 3 | Carte bleue | 48.849 | 2.345 | Après Fontainebleau, récupérer le code 4807 en cliquant sur la carte |
| 4 | Van | 48.850 | 2.600 | Saisir 4807 dans le formulaire pour récupérer le van |
| 5 | Calanques – Sormiou | 43.212 | 5.420 | Avoir récupéré le van |
| 6 | Gorges du Verdon | 43.734444 | 6.360556 | Avoir récupéré les Calanques |
| 7 | Ailefroide | 44.88736 | 6.44581 | Avoir récupéré le Verdon |

La récupération des cinq objets du carnet déclenche l’écran de victoire.

## Structure du projet

- `docker-compose.yml` : configuration des services Docker.
- `db/jeu.sql` : création et remplissage de la base.
- `apache-php/src/index.inc.php` : routes et API PHP.
- `apache-php/src/views/` : pages d’accueil et de jeu.
- `apache-php/src/assets/js/map.js` : carte et logique du jeu.
- `apache-php/src/assets/css/style.css` : mise en forme.
- `apache-php/src/assets/img/` : images.
- `data/style_heatmap.txt` : modèle de style GeoServer.

## État actuel et éléments à finaliser

Le chargement initial de tous les objets est à remplacer par un chargement progressif des marqueurs selon les dépendances. Le champ `depart` existe mais n’est pas exploité pour filtrer les objets. La sélection de l’objet dans l’inventaire et les appels API associés aux déblocages restent à compléter. Le score, le pseudo, leur sauvegarde en base et le classement sur l’accueil sont implémentés (voir Calcul du score).

Avant le rendu, exporter la configuration GeoServer et la base :

```bash
docker compose cp geoserver:/opt/geoserver/data_dir/workspaces/. ./geoserver-workspaces/
docker compose exec -T db pg_dump --inserts -U postgres -d mydb > db/backup.sql
```

Pour le dump, utiliser un terminal Bash ou une redirection préservant l’encodage du SQL. Le script `jeu.sql` fournit déjà les données initiales du jeu.


## Calcul du score

Le joueur commence avec 1000 points. Chaque seconde écoulée retire un point, chaque activation du mode triche retire 50 points et chaque code incorrect retire 10 points. Le score est arrêté à la victoire et ne peut pas être négatif. Ce calcul récompense la rapidité et la résolution autonome des énigmes. Le pseudo et le score sont enregistrés dans PostgreSQL via `POST /api/scores`. La page d’accueil affiche les dix meilleurs scores, du plus élevé au plus faible. Le calcul est réalisé côté client et ne constitue pas un dispositif anti-triche sécurisé.

Pour une base existante, exécuter `Get-Content -Raw db/scores.sql | docker compose exec -T db psql -U postgres -d mydb` dans PowerShell.
