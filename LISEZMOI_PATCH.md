# Patch RNMada — fonctionnalités manquantes

## Fichiers à remplacer dans le projet

| Fichier fourni | À copier vers |
|---|---|
| `app/Controllers/Poi.php` | `RNMada-main/app/Controllers/Poi.php` |
| `app/Config/Routes.php` | `RNMada-main/app/Config/Routes.php` |
| `app/Views/poi_list.php` | `RNMada-main/app/Views/poi_list.php` |
| `sql_ajouts.sql` | à exécuter avec `psql -U postgres -d projet_sig -f sql_ajouts.sql` |

## Ce qui a été corrigé / ajouté

### 1. Liste complète des Routes Nationales (Mandresy)
- Nouveau bouton **"📋 Liste des Routes Nationales"** dans l'en-tête → ouvre une fenêtre modale listant toutes les RN (`ref`, villes principales, longueur, groupe), à partir de `/pois/refs` (déjà existant côté back, seulement affiché en modal côté front maintenant).

### 2. Définition d'itinéraire libre + POIs le long du trajet (Aina)
- Nouveau bloc **"Définir un itinéraire"** : deux champs (ville de départ / ville d'arrivée) avec autocomplete alimenté par le nouvel endpoint `GET /pois/villes`.
- Bouton **Calculer** : construit un itinéraire OSRM (via Leaflet Routing Machine) entre les deux villes choisies, quelles qu'elles soient (pas seulement les villes d'une RN prédéfinie).
- Après calcul, le tracé exact (polyline) est envoyé au nouvel endpoint `POST /pois/near-route`, qui effectue une **vraie recherche spatiale** (`ST_DWithin` sur `geography`) pour retrouver tous les restaurants, pharmacies et stations situés à proximité réelle du trajet — et plus seulement les POIs déjà taggés avec un `rn_ref` en base.
- Bouton **Effacer** pour retirer l'itinéraire et revenir à la liste normale.

### 3. Affichage par catégorie (Kenny)
- Inchangé, toujours fonctionnel (`Tous / Restaurants / Pharmacies / Stations`), et s'applique désormais aussi bien à la liste normale qu'aux résultats d'un itinéraire libre en cours.

### 4. Filtre par rayon (Jeremie)
- Nouveau sélecteur **"Rayon"** (≤200 m / ≤500 m / ≤1 km / ≤2 km / ≤5 km / tous).
- S'applique :
  - à la liste normale (filtre `distance_m` déjà stocké dans la vue `pois_autour_rn`, via le paramètre `radius` ajouté à `GET /pois/json`) ;
  - à la recherche le long d'un itinéraire libre (paramètre `radius` envoyé à `POST /pois/near-route`).

### 5. Estimation du trajet (Rovatiana)
- Après calcul d'un itinéraire libre, un encart affiche **la distance totale (km)** et **la durée estimée** (h/min), extraites de l'événement `routesfound` de Leaflet Routing Machine (`route.summary.totalDistance` / `totalTime`).

## Nouvelles routes ajoutées

```
GET  /pois/villes      -> liste des villes (nom, lat, lng) pour l'itinéraire libre
POST /pois/near-route  -> POIs dans un rayon donné le long d'un tracé (coords + radius + type)
```

## Points d'attention

- `poisNearRoute()` suppose que la table `poi` a une colonne `geom` en SRID 4326 (WGS84). C'est le cas normalement d'après `setup.sql` / l'import `ogr2ogr`.
- La route `POST /pois/near-route` n'est pas protégée par CSRF car le filtre `csrf` est déjà désactivé globalement dans `app/Config/Filters.php` de ce projet (ligne commentée). Si vous l'activez un jour, il faudra soit exclure cette route, soit envoyer le jeton CSRF depuis le JS.
- Le service de routage utilisé est l'instance publique `router.project-osrm.org` (comme dans le code d'origine) : limitée en usage, à remplacer par une instance OSRM auto-hébergée en production.
