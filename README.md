# Les Grimpos – Le carnet perdu

## Démarrage rapide (Windows / Docker Desktop)

Ouvrir Docker Desktop, puis un terminal PowerShell dans le dossier contenant `docker-compose.yml`.

```powershell
docker compose up -d --build web db
```

Ouvrir **http://localhost:1234** dans le navigateur. Le fond OpenStreetMap et la bibliothèque OpenLayers nécessitent Internet. Les autres services du dépôt restent disponibles mais ne sont pas nécessaires pour jouer.

Si PostgreSQL utilisait déjà un volume Docker, le nouveau script SQL ne sera pas exécuté automatiquement. Après démarrage de la base, lancer :

```powershell
Get-Content -Raw -Encoding UTF8 .\db\jeu.sql | docker compose exec -T db psql -v ON_ERROR_STOP=1 -U postgres -d mydb
```

Si PowerShell utilise un encodage ancien et altère les accents, utiliser cette variante qui transmet le fichier sans conversion :

```powershell
cmd /c "docker compose exec -T db psql -v ON_ERROR_STOP=1 -U postgres -d mydb < db\jeu.sql"
```

La commande est sans suppression de données et peut être relancée. Ne pas utiliser `docker compose down -v` si vous souhaitez conserver les anciennes données.

## Fonctionnement

- Une énigme active à la fois, avec indice facultatif.
- Explorer la carte. Au zoom 14 ou supérieur (réglable par spot), un mousqueton est révélé uniquement si la zone visible contient le spot actif.
- Cliquer sur le mousqueton pour obtenir sa fiche et son chiffre secret. Aucun champ de réponse par nom.
- Après trois découvertes, saisir les trois chiffres du carnet dans leur ordre de découverte. Le dernier cadenas termine la mission.
- La collection est consultable sur la carte et dans le panneau. La progression est sauvegardée dans la session PHP du navigateur, sans compte utilisateur. Elle ne constitue pas un stockage permanent entre appareils ou après expiration de session.

## Fichiers principaux

| Fichier | Rôle |
|---|---|
| `apache-php/src/index.inc.php` | Routes Flight et API JSON |
| `apache-php/src/jeu.inc.php` | Connexion PostgreSQL, état du jeu et progression |
| `apache-php/src/views/accueil.php` | Histoire et lancement |
| `apache-php/src/views/jeu.php` | Interface du jeu |
| `apache-php/src/assets/js/map.js` | OpenLayers, zoom, clic, couches et appels fetch |
| `apache-php/src/assets/css/style.css` | Mise en page |
| `apache-php/src/assets/img/mousqueton.svg` | Objet virtuel |
| `db/jeu.sql` | Table PostGIS et 9 énigmes de démonstration |
| `docker-compose.yml` | Initialisation automatique du nouveau SQL sur une base neuve |

## Ajouter des spots

Ajouter des lignes dans `db/jeu.sql` en leur donnant un identifiant unique croissant, puis réexécuter le script. Les énigmes sont proposées dans l’ordre des identifiants. Le jeu calcule automatiquement le total et les groupes de trois. `ON CONFLICT DO NOTHING` évite les doublons ; pour modifier un spot déjà importé, utiliser une requête `UPDATE`. Recommencer une partie après avoir modifié la liste.

Les coordonnées des neuf exemples sont des repères approximatifs de jeu, pas des coordonnées de voies vérifiées. La colonne `photo` est prévue pour accueillir des photographies autorisées mais reste vide dans cette version.

## Couches GeoServer facultatives

Le fond OSM est visible sans GeoServer. Pour activer les couches de régions, départements, communes et cours d’eau, lancer `docker compose up -d geoserver`, publier vos données dans GeoServer puis adapter les quatre noms `data-wms` dans `views/jeu.php` aux noms qualifiés réellement publiés (par exemple `grimpos:cours_d_eau`). Le dépôt initial ne contenait ni les données ni les workspaces GeoServer ; ces couches ne sont donc pas préconfigurées.

## Vérifications et limites

Le lien fourni du cours (`https://ensg_dei.gitlab.io/web-az/principes/www/`) était inaccessible. Le développement reprend donc le dépôt fourni : HTML, CSS, JavaScript, OpenLayers, WMS, PHP, Flight, PostgreSQL/PostGIS et Docker. Les sessions PHP, l’événement de zoom et l’interrogation par emprise devront être comparés au cours exact. Aucune nouvelle bibliothèque applicative n’a été ajoutée.

Syntaxe PHP et JS vérifiée. Le parcours des neuf spots, les codes, les refus de collecte sans révélation et la remise à zéro ont été testés sur les routes Flight avec PostgreSQL simulé. Docker, PostgreSQL/PostGIS réel, les services externes et le rendu navigateur n’ont pas pu être testés ici. Le jeu est destiné à un usage pédagogique ; il ne possède pas de protection anti-triche complète.

---

# Documentation originale Docker Starter Kit

Construit un environnement Docker avec Apache+PHP+Flight, Postgres/PostGIS, pgAdmin, GeoServer.

## Structure générale

L’environnement est composé de 5 services (définis dans `docker-compose.yml`) :

| Service                | Nom interne | Rôle                                    | Ports exposés (hôte:docker) | Volume principal                         |
| ---------------------- | ----------- | --------------------------------------- | --------------------------- | ---------------------------------------- |
| **Apache+PHP**         | web         | Serveur web pour application Flight PHP | `1234:80`                   | `./apache-php/src:/var/www/html`         |
| **PostgreSQL+PostGIS** | db          | Base de données spatiale                | `5432`                      | `pg_data:/var/lib/postgresql/data`       |
| **pgAdmin**            | pgadmin     | Interface web pour gérer Postgres       | `5050:80`                   | `pgadmin_data:/var/lib/pgadmin`          |
| **GeoServer**          | geoserver   | Serveur cartographique (WMS, WFS, WCS)  | `8080:8080`                 | `geoserver_data:/opt/geoserver/data_dir` |
| **GDAL**               | gdal        | Librairie de conversion de données géo  |                             | `./data:/data`

## Détails des services

### Apache+PHP+Flight

- basé sur `./apache-php/Dockerfile`
- fichiers sources dans `./apache-php/src`
- http://localhost:1234

### Postgres+PostGIS

- user: `postgres`, pass: `postgres`, base: `mydb`, port: `5432`
- exécute `./db/init.sql` au premier démarrage (contruit une table points, avec 3 points)

### pgadmin

- user: `admin@admin.com`, pass: `admin`
- permet de se connecter à postgres si besoin (host `db`, port `5432`, user/pass, sans SSL)
- http://localhost:5050

### GeoServer

- user: `admin`, pass: `geoserver`
- http://localhost:8080/geoserver

### GDAL

- permet de faire des transformations de rasters ou vecteurs
- accède au dossier `./data`
- ouvrir un shell dans le conteneur: `docker compose run --rm -it gdal sh`
- exécuter des commandes GDAL

## Volumes & persistance

Les volumes Docker permettent de conserver les données même si le conteneur est supprimé et/ou relancé :

- un volume pour Apache+PHP (monté sur le dossier `./apache-php/src`)
- trois autres volumes Docker pour les données (attention, les données de ces volumes ne sont pas accessibles en local, voir «Sauvegarde» plus loin)
- un volume pour les données géospatiales (`./data`)

```yml
volumes:
  pg_data:
  pgadmin_data:
  geoserver_data:
```

- `pg_data` stocke la base PostGIS (schémas, données, utilisateurs)
- `pgadmin_data` stocke les données pgadmin (connexions)
- `geoserver_data` stocke la configuration GeoServer (workspaces)

## Commandes de base

```sh
# lance la stack Docker
docker compose up
docker compose up -d # en mode daemon

# arrête la stack
docker compose down
docker compose down -v # supprime en plus les volumes
```

## Sauvegarde

Pour récupérer en local les données de la BDD et de GeoServer, exécutez les scripts respectifs depuis la racine du projet

```sh
# Copie des workspaces GeoServer
# docker compose cp <container>:<from> <to>
docker compose cp geoserver:/opt/geoserver/data_dir/workspaces/. ./geoserver-workspaces/

# Export SQL de la base (dump)
docker compose exec -t db pg_dump --inserts -U postgres -d mydb > "./db/backup.sql"
```

- un dossier `./geoserver-workspaces` est créé pour les données des workspaces GeoServer
- un fichier `./db/backup.sql` est créé pour un dump de la BDD
