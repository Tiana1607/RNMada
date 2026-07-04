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

# 2. Import GPKG
ogr2ogr -f "PostgreSQL" PG:"host=localhost user=postgres dbname=projet_sig password=j" \
  -nln routes_nationales -lco GEOMETRY_NAME=geom -nlt PROMOTE_TO_MULTI \
  data/RN_mada.gpkg roads

ogr2ogr -f "PostgreSQL" PG:"host=localhost user=postgres dbname=projet_sig password=j" \
  -nln poi -lco GEOMETRY_NAME=geom \
  data/poi.gpkg points_of_interest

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
