CREATE EXTENSION IF NOT EXISTS postgis;

DROP TABLE IF EXISTS objects;

CREATE TABLE IF NOT EXISTS objects (
    id INTEGER PRIMARY KEY,
    nom TEXT NOT NULL,
    region TEXT NOT NULL,
    departement TEXT NOT NULL,
    cotation TEXT NOT NULL,
    titre TEXT NOT NULL,
    enigme TEXT NOT NULL,
    indice TEXT NOT NULL,
    description TEXT NOT NULL,
    code INTEGER,
    zoom_min INTEGER NOT NULL DEFAULT 12 CHECK (zoom_min BETWEEN 8 AND 18),
    photo TEXT,
	type_objet TEXT,
	depart BOOL DEFAULT false,
	id_bloque TEXT DEFAULT NULL,
	indice_bloque TEXT NOT NULL,
	id_suivant TEXT NULL,
	
    geom geometry(Point, 4326) NOT NULL
);

INSERT INTO objects (id, nom, region, departement, cotation, titre, enigme, indice, description, code, zoom_min, photo, type_objet, depart, id_bloque, indice_bloque, id_suivant, geom) VALUES
(1, 'Fontainebleau –  Coquibus Rumont - Soudain Seul', 'Île-de-France', 'Seine-et-Marne (77)', 'Bloc, 9a', 'La forêt mystérieuse', 'Je suis dans le département 77, au sud de Paris. Mes rochers de grès sont cachés dans une grande forêt. Retrouve le secteur du Coquibus Rumont.', 'Cherche entre Milly-la-Forêt et Arbonne-la-Forêt, au nord de la D837.', 'Soudain Seul 9a ouvert par le belge Simon Lorenzi en 2021. Un des bloc les plus durs de la forêt, coté à 9A', 0, 12, 'soudain_seul.jpg', 'recuperable', True, '', '', '2', ST_SetSRID(ST_MakePoint(2.5062947,48.4104619),4326)),
(2, 'Van', 'Île-de-France', '', '600 euros', 'Le moyen de transport van-life', 'En région parisienne, un super van VolksWagen est bradé pour quelques centaines d''euros. Récupère le pour pouvoir rejoindre le prochain spot.', 'Cherche à l''est de Paris, dans une contré lointaine appelée Champs-Sur-Marne.', '', 0, 12, 'van.jpg', 'bloque_code', True, '', 'Oups ! Tu as besoin de ton code de carte bleu. Mais tu l''as oubliée au vieux campeur, quand tu as acheté la corde dernier cri. Retournes y et souviens toi du code.', '3', ST_SetSRID(ST_MakePoint(2.60,48.85),4326)),
(6, 'Carte bleu', 'Île-de-France', '', '', 'Le nerf de la guerre', 'Récupère ta carte au vieux campeur.', 'Cherche au sud de Notre Dame', '', 4807, 12, 'carte_credit_large.png', 'code', True, '1', 'Commence par t''entrainer a fontainebleau avant de t''acheter un van.', '2', ST_SetSRID(ST_MakePoint(2.345,48.849),4326)),
(3, 'Calanques – Sormiou', 'Provence-Alpes-Côte d''Azur', 'Bouches-du-Rhône (13)', 'Grande voie, 5c', 'La mer et le calcaire', 'Au sud de Marseille, une calanque au nom de Sormiou abrite des falaises au bord de la Méditerranée. Retrouve cette anse.', 'Cherche au sud du quartier des Baumettes, vers 43,21° N.', 'Le pas de rébuffat fait partie d''une des lignes les plus connues des calanques. Il faut parfois s''élancer dans le vide pour passer d''un rocher à l''autre', 0, 12, 'pas_de_rebuffat.jpg', 'bloque_objet', True, '2', 'Entraine toi sur des sites de bloc. Fontainebleau est réputé pour ça. Tu as aussi besoin d''un van pour venir jusqu''ici.', '4', ST_SetSRID(ST_MakePoint(5.420,43.212),4326)),
(4, 'Gorges du Verdon – la Ramirole - DNA', 'Provence-Alpes-Côte d''Azur', 'Alpes-de-Haute-Provence (04)', 'Grande voie, 9c', 'Au fil de l''eau', 'Une rivière a creusé de grandes gorges entre le Var et les Alpes-de-Haute-Provence. Cherche le village de La Palud-sur-Verdon.', 'Le village se trouve à l''est du lac de Sainte-Croix.', 'DNA est la voie la plus difficile de France et fait partie des quatre 9c dans le monde', 0, 12, 'dna.jpg', 'bloque_objet', True, '3', 'Cette voie demande de l''expérience. Entraine toi vers Marseille au bord de l''eau.', '5', ST_SetSRID(ST_MakePoint(6.360556,43.734444),4326)),
(5, 'Ailefroide', 'Provence-Alpes-Côte d''Azur', 'Hautes-Alpes (05)', 'Haute montagne, 8a+', 'Le village des grimpeurs', 'Dans le massif des Ecrins, la Mecques des grimpeurs, un village évoquant le froid qu''on y ressent toute l''année.', 'Cherche à l''ouest de Briançon, au fond d''une vallée menant aux hauts sommets du massif des Ecrins.', 'Ailefroide est un village connu pour ses superbes grandes voies. Asproman est la grande voie la plus technique de la vallée.', 0, 12, 'ailefroide.jpg', 'bloque_objet', True, '4', 'Tu es en haute montagne. Tu devrais t''entrainer dans tous les autres spots avant de venir ici.', '', ST_SetSRID(ST_MakePoint(6.44581,44.88736),4326))

;



select * from objects

CREATE TABLE IF NOT EXISTS scores (
    id SERIAL PRIMARY KEY,
    pseudo VARCHAR(30) NOT NULL,
    score INTEGER NOT NULL CHECK (score BETWEEN 0 AND 1000),
    date_partie TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
