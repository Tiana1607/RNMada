# RNMada — Carte interactive des Routes Nationales de Madagascar

Application web CI4 + Leaflet + OSRM pour visualiser les POIs (restaurants, pharmacies, stations-service) autour des RN malgaches.

---

## Prérequis

- **PostgreSQL 15+** avec extensions PostGIS et pgRouting
- **PHP 8.2+** avec extensions `intl`, `mbstring`, `curl`, `pgsql`
- **Composer** (gestionnaire de dépendances PHP)
- **GDAL** (outil `ogr2ogr` pour l'import des GPKG)
- Navigateur web moderne

## Installation

### 1. Base de données PostgreSQL

```bash
# Créer la base
createdb -U postgres projet_sig

# Se connecter et installer les extensions
psql -U postgres -d projet_sig -c "CREATE EXTENSION postgis;"
psql -U postgres -d projet_sig -c "CREATE EXTENSION postgis_topology;"
psql -U postgres -d projet_sig -c "CREATE EXTENSION pgrouting;"
```

### 2. Importer les données GPKG

```bash
# Se placer dans le dossier data/
cd data/

# Routes nationales (fichier RN_mada.gpkg, couche "roads")
# Seules les colonnes utiles sont importées
ogr2ogr -f "PostgreSQL" PG:"host=localhost user=postgres dbname=projet_sig password=postgres" \
  -nln routes_nationales -lco GEOMETRY_NAME=geom \
  -select "name,highway,adm1_name,adm2_name" \
  -nlt PROMOTE_TO_MULTI RN_mada.gpkg roads

# POIs (fichier poi.gpkg, couche "points_of_interest")
ogr2ogr -f "PostgreSQL" PG:"host=localhost user=postgres dbname=projet_sig password=postgres" \
  -nln poi -lco GEOMETRY_NAME=geom \
  -select "name,amenity,opening_hours,addr_street,addr_city" \
  poi.gpkg points_of_interest
```

### 3. Exécuter le script SQL complet

```bash
psql -U postgres -d projet_sig -f setup.sql
```

Ce script effectue :
- Création des tables `villes` et `rn_officielles`
- Insertion des 112 villes avec leurs coordonnées GPS
- Insertion des 69 routes nationales officielles
- Assignation des numéros RN aux segments routiers OSM (par nom puis par proximité spatiale)
- Création de la vue matérialisée `pois_autour_rn` (buffer 1 km)

### 4. Configurer l'application web

```bash
# Installer les dépendances PHP
composer install

# Copier et éditer le fichier .env
cp env .env
```

Dans `.env`, configurer :
```ini
CI_ENVIRONMENT = development
database.default.hostname = localhost
database.default.database = projet_sig
database.default.username = postgres
database.default.password = j
database.default.DBDriver = Postgre
database.default.port = 5432
```

### 5. Lancer le serveur

```bash
php spark serve
```

Ouvrir http://localhost:8080 dans le navigateur.

## Structure du projet

```
RNMada/
├── app/
│   ├── Config/
│   │   ├── Database.php      # Connexion PostgreSQL
│   │   └── Routes.php        # Routes de l'API
│   ├── Controllers/
│   │   └── Poi.php           # Endpoints : /pois/json, /pois/refs, /pois/route
│   └── Views/
│       └── poi_list.php      # Page Leaflet (carte, autocomplete, routage OSRM)
├── data/
│   ├── RN_mada.gpkg          # Fichier GPKG des routes (couche "roads")
│   ├── poi.gpkg              # Fichier GPKG des POIs (couche "points_of_interest")
│   ├── setup.sql             # Script SQL complet (tables + matching + vue)
│   ├── 02_rn_officielles.sql # Script original (création table rn_officielles)
│   └── 04_fix_all_rn.sql     # Script de matching amélioré
└── README.md
```

## Dépannage

- **Erreur `could not locate cities`** : vérifier que les villes sont bien dans la table `villes`
- **Pas de POIs affichés** : vérifier que la vue `pois_autour_rn` contient des données (`SELECT COUNT(*) FROM pois_autour_rn`)
- **Carte blanche** : vérifier la connexion PostgreSQL dans `.env` et `app/Config/Database.php`
- **Routage OSRM ne fonctionne pas** : l'API publique `router.project-osrm.org` nécessite une connexion internet

## Remarques

- Les données POIs proviennent d'OpenStreetMap (couverture partielle de Madagascar)
- Le routage OSRM utilise les villes principales comme waypoints (pas le tracé exact de la RN)
- Certaines RN très courtes (< 5 km) n'ont pas de segments OSM et utilisent un point de repère approximatif
