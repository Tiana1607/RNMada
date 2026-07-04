#!/bin/bash
# ============================================================
# Script d'installation complet : RNMada
# Usage : bash setup.sh
# ============================================================
set -e

DB_NAME="projet_sig"
DB_USER="postgres"
DB_PASS="postgres"
DB_HOST="localhost"

GPKG_ROADS="data/RN_mada.gpkg"
GPKG_POI="data/poi.gpkg"
SQL_SETUP="data/setup.sql"

echo "=== 1/4 : Création de la base de données ==="
createdb -h "$DB_HOST" -U "$DB_USER" "$DB_NAME" 2>/dev/null || true

echo "=== 2/4 : Extensions PostGIS ==="
psql -h "$DB_HOST" -U "$DB_USER" -d "$DB_NAME" -c "CREATE EXTENSION IF NOT EXISTS postgis;"
psql -h "$DB_HOST" -U "$DB_USER" -d "$DB_NAME" -c "CREATE EXTENSION IF NOT EXISTS postgis_topology;"
psql -h "$DB_HOST" -U "$DB_USER" -d "$DB_NAME" -c "CREATE EXTENSION IF NOT EXISTS pgrouting;"

echo "=== 3/4 : Import des GPKG ==="
# Supprimer les anciennes tables
psql -h "$DB_HOST" -U "$DB_USER" -d "$DB_NAME" -c "DROP TABLE IF EXISTS routes_nationales CASCADE;"
psql -h "$DB_HOST" -U "$DB_USER" -d "$DB_NAME" -c "DROP TABLE IF EXISTS poi CASCADE;"

# Routes nationales
ogr2ogr -f "PostgreSQL" \
  PG:"host=$DB_HOST user=$DB_USER dbname=$DB_NAME password=$DB_PASS" \
  -nln routes_nationales \
  -lco GEOMETRY_NAME=geom \
  -nlt PROMOTE_TO_MULTI \
  "$GPKG_ROADS" roads

# POIs
ogr2ogr -f "PostgreSQL" \
  PG:"host=$DB_HOST user=$DB_USER dbname=$DB_NAME password=$DB_PASS" \
  -nln poi \
  -lco GEOMETRY_NAME=geom \
  "$GPKG_POI" points_of_interest

echo "=== 4/4 : Exécution du script SQL ==="
psql -h "$DB_HOST" -U "$DB_USER" -d "$DB_NAME" -f "$SQL_SETUP"

echo ""
echo "=== TERMINÉ ==="
echo "Lancez : php spark serve"
echo "Puis ouvrez http://localhost:8080"
