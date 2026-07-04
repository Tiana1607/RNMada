# RNMada — Carte interactive des Routes Nationales de Madagascar

Application web CI4 + Leaflet + OSRM pour visualiser les POIs (restaurants, pharmacies, stations-service) autour des RN malgaches.

---

## Prérequis

- **PostgreSQL 15+** avec PostGIS et pgRouting
- **PHP 8.2+** avec `intl`, `mbstring`, `curl`, `pgsql`
- **Composer**
- **GDAL** (`ogr2ogr`)
- Navigateur web

## Installation rapide

```bash
bash setup.sh
```

## Installation manuelle

```bash
# 1. Base de données + extensions
createdb -h localhost -U postgres projet_sig
psql -h localhost -U postgres -d projet_sig -c "CREATE EXTENSION postgis;"
psql -h localhost -U postgres -d projet_sig -c "CREATE EXTENSION postgis_topology;"
psql -h localhost -U postgres -d projet_sig -c "CREATE EXTENSION pgrouting;"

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

# 3. Script SQL
psql -h localhost -U postgres -d projet_sig -f data/setup.sql

# 4. Config + lancement
cp env .env
# Éditer .env : database.default.password = j
composer install
php spark serve
```

Ouvrir http://localhost:8080

## Structure

```
RNMada/
├── app/
│   ├── Config/Database.php
│   ├── Config/Routes.php
│   ├── Controllers/Poi.php      # API JSON
│   └── Views/poi_list.php        # Carte Leaflet
├── data/
│   ├── RN_mada.gpkg              # Routes OSM
│   ├── poi.gpkg                  # POIs OSM
│   └── setup.sql                 # Tables + matching + vue
├── setup.sh                      # Installation automatique
└── README.md
```

## Dépannage

- **`could not locate cities`** → villes absentes de `villes`
- **Pas de POIs** → `SELECT COUNT(*) FROM pois_autour_rn`
- **Carte blanche** → connexion PostgreSQL dans `.env`
- **OSRM ne répond pas** → besoin internet (`router.project-osrm.org`)

## Remarques

- Données POIs = OpenStreetMap (couverture partielle)
- Routage OSRM = waypoints via villes principales
- Certaines RN très courtes (< 5 km) utilisent un point approximatif
