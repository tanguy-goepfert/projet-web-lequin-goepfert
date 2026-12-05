-- Données de démonstration : les points sont des repères de jeu approximatifs,
-- pas des coordonnées d'accès aux voies d'escalade.
CREATE EXTENSION IF NOT EXISTS postgis;

CREATE TABLE IF NOT EXISTS spots (
    id INTEGER PRIMARY KEY,
    nom TEXT NOT NULL,
    region TEXT NOT NULL,
    departement TEXT NOT NULL,
    type_escalade TEXT NOT NULL,
    titre TEXT NOT NULL,
    enigme TEXT NOT NULL,
    indice TEXT NOT NULL,
    description TEXT NOT NULL,
    chiffre INTEGER NOT NULL CHECK (chiffre BETWEEN 0 AND 9),
    zoom_min INTEGER NOT NULL DEFAULT 12 CHECK (zoom_min BETWEEN 10 AND 18),
    photo TEXT,
    geom geometry(Point, 4326) NOT NULL
);

INSERT INTO spots (id, nom, region, departement, type_escalade, titre, enigme, indice, description, chiffre, zoom_min, geom) VALUES
(1, 'Fontainebleau – Bas Cuvier', 'Île-de-France', 'Seine-et-Marne (77)', 'Bloc', 'La forêt mystérieuse', 'Je suis dans le département 77, au sud de Paris. Mes rochers de grès sont cachés dans une grande forêt. Retrouve le secteur du Bas Cuvier.', 'Cherche entre Barbizon et Fontainebleau, près de la D607.', 'La forêt de Fontainebleau est célèbre pour ses blocs de grès.', 4, 14, ST_SetSRID(ST_MakePoint(2.635,48.445),4326)),
(2, 'Gorges du Verdon – La Palud', 'Provence-Alpes-Côte d''Azur', 'Alpes-de-Haute-Provence (04)', 'Falaise', 'Au fil de l''eau', 'Une rivière a creusé de grandes gorges entre le Var et les Alpes-de-Haute-Provence. Cherche le village de La Palud-sur-Verdon.', 'Le village se trouve à l''est du lac de Sainte-Croix.', 'Les gorges du Verdon sont réputées pour leurs grandes parois calcaires.', 7, 14, ST_SetSRID(ST_MakePoint(6.342,43.779),4326)),
(3, 'Calanques – Sormiou', 'Provence-Alpes-Côte d''Azur', 'Bouches-du-Rhône (13)', 'Falaise', 'La mer et le calcaire', 'Au sud de Marseille, une calanque au nom de Sormiou abrite des falaises au bord de la Méditerranée. Retrouve cette anse.', 'Cherche au sud du quartier des Baumettes, vers 43,21° N.', 'Les Calanques offrent des paysages maritimes et des falaises calcaires.', 2, 14, ST_SetSRID(ST_MakePoint(5.420,43.212),4326)),
(4, 'Orpierre', 'Provence-Alpes-Côte d''Azur', 'Hautes-Alpes (05)', 'Falaise', 'Le village des grimpeurs', 'Dans les Hautes-Alpes, un village au nom évoquant la pierre est dominé par des falaises. Il est situé au sud de Serres.', 'Cherche à l''ouest de Laragne-Montéglin.', 'Orpierre est un village connu pour ses falaises équipées.', 6, 14, ST_SetSRID(ST_MakePoint(5.693,44.313),4326)),
(5, 'Buoux', 'Provence-Alpes-Côte d''Azur', 'Vaucluse (84)', 'Falaise', 'Le secret du Luberon', 'Au sud d''Apt, dans le Luberon, le village de Buoux est proche de falaises historiques. Cherche la vallée de l''Aigue Brun.', 'Explore au sud du village de Buoux, autour du fort.', 'Buoux est un site historique de l''escalade sportive.', 1, 14, ST_SetSRID(ST_MakePoint(5.378,43.829),4326)),
(6, 'Saint-Léger-du-Ventoux', 'Provence-Alpes-Côte d''Azur', 'Vaucluse (84)', 'Falaise', 'Au nord du géant', 'Je suis un site de falaise dans la vallée du Toulourenc, au nord du mont Ventoux. Retrouve le village de Saint-Léger.', 'Cherche à l''est de Malaucène, le long du Toulourenc.', 'Les falaises du secteur sont connues des amateurs d''escalade sportive.', 8, 14, ST_SetSRID(ST_MakePoint(5.252,44.205),4326)),
(7, 'Pen-Hir', 'Bretagne', 'Finistère (29)', 'Falaise', 'Au bout de la terre', 'Dans le Finistère, sur la presqu''île de Crozon, une pointe rocheuse fait face à l''océan Atlantique. Retrouve la pointe de Pen-Hir.', 'Cherche au sud-ouest de Camaret-sur-Mer.', 'La pointe de Pen-Hir est connue pour ses falaises maritimes.', 3, 14, ST_SetSRID(ST_MakePoint(-4.621,48.258),4326)),
(8, 'Les Andelys', 'Normandie', 'Eure (27)', 'Falaise', 'Les méandres de la Seine', 'Je me trouve dans l''Eure, près des falaises de la Seine et du Château-Gaillard. Retrouve la commune des Andelys.', 'Suis la Seine au sud-est de Rouen.', 'Le secteur des Andelys offre des falaises dominant la vallée de la Seine.', 9, 14, ST_SetSRID(ST_MakePoint(1.411,49.238),4326)),
(9, 'Annot', 'Provence-Alpes-Côte d''Azur', 'Alpes-de-Haute-Provence (04)', 'Bloc et falaise', 'Le dernier grès', 'À l''est de Digne-les-Bains, un village est entouré de grands blocs de grès. Son nom commence par A. Retrouve les Grès d''Annot.', 'Cherche Annot, au nord-est du village.', 'Annot est connu pour ses formations de grès et ses secteurs de grimpe.', 5, 14, ST_SetSRID(ST_MakePoint(6.680,43.972),4326))
ON CONFLICT (id) DO NOTHING;
