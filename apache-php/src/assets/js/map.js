// Carte OpenLayers et échanges JSON avec Flight PHP.
var etat = null;
var attente = false;
var numeroRequete = 0;
var dernierObjet = null;
var $ = function (id) { return document.getElementById(id); };

var sourceObjet = new ol.source.Vector();
var sourceCollection = new ol.source.Vector();
var coucheCollection = new ol.layer.Vector({
    source: sourceCollection,
    style: new ol.style.Style({image: new ol.style.Circle({radius: 7, fill: new ol.style.Fill({color: '#456c42'}), stroke: new ol.style.Stroke({color: 'white', width: 2})})})
});
var coucheObjet = new ol.layer.Vector({
    source: sourceObjet,
    style: new ol.style.Style({image: new ol.style.Icon({src: 'assets/img/mousqueton.svg', scale: 0.9, anchor: [0.5, 0.5]})})
});
var map = new ol.Map({
    target: 'map',
    layers: [new ol.layer.Tile({source: new ol.source.OSM()}), coucheCollection, coucheObjet],
    view: new ol.View({center: ol.proj.fromLonLat([2.5, 46.5]), zoom: 6, minZoom: 5, maxZoom: 20})
});

// Les couches WMS reprennent la méthode du fichier map.js initial.
// Aucun jeu de données GeoServer n'était livré avec le dépôt.
document.querySelectorAll('[data-wms]').forEach(function (caseCouche) {
    var source = new ol.source.TileWMS({url: 'http://' + window.location.hostname + ':8080/geoserver/wms', params: {LAYERS: caseCouche.dataset.wms, TILED: true}});
    var couche = new ol.layer.Tile({source: source, visible: false, opacity: 0.6});
    map.getLayers().insertAt(1, couche);
    caseCouche.addEventListener('change', function () { couche.setVisible(caseCouche.checked); });
    source.on('tileloaderror', function () {
        $('message-carte').hidden = false;
        $('message-carte').textContent = 'Couche ' + caseCouche.dataset.wms + ' indisponible : vérifie sa publication dans GeoServer.';
    });
});

function api(url, donnees) {
    var options = {cache: 'no-store'};
    if (donnees) {
        options.method = 'POST';
        options.body = new URLSearchParams(donnees);
    }
    return fetch(url, options).then(function (reponse) {
        return reponse.json().then(function (json) {
            if (!reponse.ok || json.erreur) { throw new Error(json.erreur || 'Erreur du serveur.'); }
            return json;
        });
    });
}
function message(texte) { $('message').textContent = texte; }
function point(s) {
    return new ol.Feature({geometry: new ol.geom.Point(ol.proj.fromLonLat([Number(s.lon), Number(s.lat)])), spot: s});
}
function effacerObjet() {
    numeroRequete++;
    dernierObjet = null;
    sourceObjet.clear();
}
function afficherFiche(s) {
    var div = $('fiche');
    div.replaceChildren();
    var titre = document.createElement('h2'); titre.textContent = s.nom; div.appendChild(titre);
    if (s.photo) {
        var image = document.createElement('img'); image.src = s.photo; image.alt = s.nom; div.appendChild(image);
    }
    var infos = document.createElement('p'); infos.textContent = s.region + ' · ' + s.departement + ' · ' + s.type_escalade; div.appendChild(infos);
    var desc = document.createElement('p'); desc.textContent = s.description; div.appendChild(desc);
    var chiffre = document.createElement('p'); chiffre.className = 'chiffre'; chiffre.textContent = 'Chiffre secret : ' + s.chiffre; div.appendChild(chiffre);
    $('decouverte').hidden = false;
}
function afficherCollection() {
    sourceCollection.clear();
    $('collection').replaceChildren();
    if (!etat.collection.length) { $('collection').textContent = 'Aucun spot découvert pour le moment.'; }
    etat.collection.forEach(function (s) {
        sourceCollection.addFeature(point(s));
        var item = document.createElement('button'); item.className = 'spot'; item.type = 'button';
        item.textContent = s.nom + ' — chiffre ' + s.chiffre;
        item.addEventListener('click', function () { afficherFiche(s); effacerObjet(); map.getView().animate({center: ol.proj.fromLonLat([Number(s.lon), Number(s.lat)]), zoom: 14, duration: 350}); });
        $('collection').appendChild(item);
    });
}
function afficherEtat(nouveau, decouverte) {
    etat = nouveau;
    effacerObjet();
    $('progression').textContent = etat.nombre + ' / ' + etat.total + ' spots';
    $('compteur').textContent = '(' + etat.nombre + ')';
    $('indice').hidden = true;
    $('voir-indice').textContent = 'Afficher un indice';
    $('voir-indice').hidden = !etat.enigme;
    $('form-code').hidden = !etat.verrou;
    $('decouverte').hidden = true;
    $('code').value = '';
    afficherCollection();
    if (etat.fini) {
        $('numero').textContent = 'MISSION TERMINÉE';
        $('titre').textContent = 'Carnet reconstitué !';
        $('enigme').textContent = 'Tu as retrouvé tous les spots et ouvert le dernier cadenas.';
    } else if (etat.verrou) {
        $('numero').textContent = 'CADENAS SECRET';
        $('titre').textContent = 'Ouvre le carnet';
        $('enigme').textContent = 'Assemble les ' + etat.longueur_code + ' derniers chiffres de ta collection, dans l’ordre de découverte.';
        $('code').maxLength = etat.longueur_code;
        $('code').minLength = etat.longueur_code;
    } else if (etat.enigme) {
        $('numero').textContent = 'ÉNIGME ' + (etat.nombre + 1) + ' / ' + etat.total;
        $('titre').textContent = etat.enigme.titre;
        $('enigme').textContent = etat.enigme.enigme;
        $('indice').textContent = etat.enigme.indice;
    }
    if (decouverte) { afficherFiche(etat.collection[etat.collection.length - 1]); }
    actualiserCarte();
}
function actualiserCarte() {
    var zoom = map.getView().getZoom();
    $('zoom').textContent = 'Zoom : ' + zoom.toFixed(1);
    effacerObjet();
    if (!etat || !etat.enigme || attente || !$('decouverte').hidden) {
        $('aide-carte').textContent = 'Consulte ton carnet pour continuer.';
        return;
    }
    var minimum = Number(etat.enigme.zoom_min);
    if (zoom < minimum) {
        $('aide-carte').textContent = 'Zoome au niveau ' + minimum + ' ou plus pour révéler le mousqueton.';
        return;
    }
    $('aide-carte').textContent = 'Explore la zone : le mousqueton apparaît si le spot est visible.';
    var emprise = ol.proj.transformExtent(map.getView().calculateExtent(map.getSize()), 'EPSG:3857', 'EPSG:4326');
    var params = new URLSearchParams({zoom: zoom, ouest: emprise[0], sud: emprise[1], est: emprise[2], nord: emprise[3]});
    var requete = numeroRequete;
    api('/api/objet?' + params.toString()).then(function (r) {
        if (requete !== numeroRequete || attente) { return; }
        if (r.objet) {
            dernierObjet = r.objet;
            sourceObjet.addFeature(point(r.objet));
            $('aide-carte').textContent = 'Mousqueton trouvé ! Clique dessus pour récupérer le spot.';
        }
    }).catch(function (e) { if (requete === numeroRequete) { message(e.message); } });
}
// Pendant un déplacement, le marqueur disparaît jusqu'à la nouvelle emprise.
map.on('movestart', effacerObjet);
map.on('moveend', actualiserCarte);
map.getView().on('change:resolution', function () {
    var zoom = map.getView().getZoom();
    $('zoom').textContent = 'Zoom : ' + zoom.toFixed(1);
    if (etat && etat.enigme && zoom < Number(etat.enigme.zoom_min)) { effacerObjet(); }
});
map.on('singleclick', function (evt) {
    if (attente || !dernierObjet || !etat || !etat.enigme || map.getView().getZoom() < Number(etat.enigme.zoom_min)) { return; }
    var f = map.forEachFeatureAtPixel(evt.pixel, function (feature) { return feature; }, {layerFilter: function (l) { return l === coucheObjet; }, hitTolerance: 4});
    if (!f) { return; }
    attente = true;
    var id = dernierObjet.id;
    effacerObjet();
    api('/api/collecter', {id: id, zoom: map.getView().getZoom()}).then(function (r) {
        attente = false; message(''); afficherEtat(r, true);
    }).catch(function (e) { attente = false; message(e.message); actualiserCarte(); });
});
map.on('pointermove', function (evt) {
    map.getTargetElement().style.cursor = map.hasFeatureAtPixel(evt.pixel, {layerFilter: function (l) { return l === coucheObjet; }}) ? 'pointer' : '';
});
$('voir-indice').addEventListener('click', function () {
    $('indice').hidden = !$('indice').hidden;
    $('voir-indice').textContent = $('indice').hidden ? 'Afficher un indice' : 'Masquer l’indice';
});
$('continuer').addEventListener('click', function () { $('decouverte').hidden = true; actualiserCarte(); });
$('afficher-collection').addEventListener('change', function () { coucheCollection.setVisible(this.checked); });
$('france').addEventListener('click', function () { map.getView().animate({center: ol.proj.fromLonLat([2.5, 46.5]), zoom: 6, duration: 350}); });
$('form-code').addEventListener('submit', function (e) {
    e.preventDefault();
    if (attente || !etat || !etat.verrou) { return; }
    attente = true;
    api('/api/code', {code: $('code').value.trim()}).then(function (r) {
        attente = false; message('Code correct !'); afficherEtat(r, false);
    }).catch(function (e) { attente = false; message(e.message); });
});
$('reset').addEventListener('click', function () {
    if (attente || !confirm('Effacer ta collection et recommencer ?')) { return; }
    attente = true; effacerObjet();
    api('/api/recommencer', {}).then(function (r) {
        attente = false; message(''); afficherEtat(r, false); $('france').click();
    }).catch(function (e) { attente = false; message(e.message); });
});
api('/api/jeu').then(function (r) { afficherEtat(r, false); }).catch(function (e) {
    $('titre').textContent = 'Jeu indisponible';
    message('Vérifie que la base PostgreSQL est démarrée et que db/jeu.sql a été exécuté. ' + e.message);
});
