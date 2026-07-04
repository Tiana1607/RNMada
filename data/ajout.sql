-- ============================================================
-- Ajouts SQL recommandés pour les nouvelles fonctionnalités
-- (itinéraire libre + filtre par rayon le long du tracé)
-- ============================================================

-- Vérifie que la géométrie est bien en SRID 4326 (WGS84), requis par
-- ST_DWithin(...::geography, ...) utilisé dans Poi::poisNearRoute()
-- SELECT DISTINCT ST_SRID(geom) FROM poi;

-- Index spatial (déjà présent normalement, on le recrée si besoin)
CREATE INDEX IF NOT EXISTS idx_poi_geom ON poi USING GIST (geom);

-- Index sur le type pour accélérer le filtre catégorie + rayon
CREATE INDEX IF NOT EXISTS idx_poi_type ON poi (type);