-- ============================================================
-- Script complet : setup.sql
-- À exécuter APRÈS l'import des GPKG (voir README.md)
-- 
-- Usage :
--   psql -U postgres -d projet_sig -f setup.sql
-- ============================================================

BEGIN;

-- ============================================================
-- 1. Extensions PostgreSQL
-- ============================================================
CREATE EXTENSION IF NOT EXISTS postgis;
CREATE EXTENSION IF NOT EXISTS postgis_topology;
CREATE EXTENSION IF NOT EXISTS pgrouting;

-- ============================================================
-- 2. Tables de référence
-- ============================================================

-- 2.1 Villes (coordonnées GPS)
DROP TABLE IF EXISTS villes CASCADE;
CREATE TABLE villes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    lat FLOAT NOT NULL,
    lng FLOAT NOT NULL,
    CONSTRAINT villes_nom_unique UNIQUE (nom)
);

INSERT INTO villes (nom, lat, lng) VALUES
('Antananarivo', -18.8792, 47.5079),
('Antsirabe', -19.8667, 47.0333),
('Ambositra', -20.53, 47.24),
('Fianarantsoa', -21.453, 47.0857),
('Toliara', -23.35, 43.6667),
('Toamasina', -18.1492, 49.4023),
('Moramanga', -18.9333, 48.2167),
('Mahajanga', -15.7167, 46.3167),
('Ambondromamy', -16.95, 46.9333),
('Antsiranana', -12.2787, 49.2917),
('Antsohihy', -14.8833, 47.9833),
('Anjozorobe', -18.40333, 47.85),
('Tsiroanomandidy', -18.76969, 46.04653),
('Maintirano', -18.06354, 44.02951),
('Maroantsetra', -15.43527, 49.73794),
('Ambilobe', -13.2, 49.05),
('Sambava', -14.26667, 50.16667),
('Antalaha', -14.90033, 50.27876),
('Morondava', -20.28472, 44.3175),
('Bekopaka', -19.14677, 44.79214),
('Antsalova', -18.66667, 44.61667),
('Maevatanana', -16.95, 46.83333),
('Mandabe', -21.05, 44.93333),
('Andranovory', -23.13333, 44.13333),
('Ambovombe', -25.17639, 46.08333),
('Mahanoro', -19.9, 48.8),
('Mananjary', -21.23034, 48.34173),
('Vangaindrano', -23.35, 47.6),
('Tolagnaro', -25.0325, 46.98333),
('Ihosy', -22.40361, 46.12583),
('Farafangana', -22.82223, 47.82615),
('Sakaraha', -22.91667, 44.54972),
('Beroroha', -21.66667, 45.16667),
('Andilamena', -17.01009, 48.57313),
('Antsampanana', -18.95, 48.06667),
('Irondro', -21.53333, 47.7),
('Manantenina', -24.28333, 47.21667),
('Ifanadiana', -21.3, 47.63333),
('Ikongo', -21.88333, 47.43333),
('Analavoky', -22.13333, 46.03333),
('Iakora', -23.1, 46.63333),
('Beraketa', -23.78333, 45.73333),
('Bekily', -24.21667, 45.28333),
('Inanavy', -22.21667, 45.25),
('Benenitra', -23.45, 45.06667),
('Katsepy', -15.76667, 46.25),
('Soalala', -15.98333, 45.35),
('Antanambao Manampotsy', -19.46667, 48.73333),
('Ambodifotatra', -16.98333, 49.85),
('Fenoarivo Atsinanana', -17.38333, 49.4),
('Vavatenina', -17.46667, 49.2),
('Marolambo', -20.05, 48.13333),
('Anosibe An''ala', -19.41667, 48.41667),
('Vohilava', -21.3, 48.26667),
('Ambohimahasoa', -21.1, 47.21667),
('Antanifotsy', -19.65, 47.31667),
('Madirofolo', -16.13333, 47.2),
('Bealanana', -14.55, 48.73333),
('Analalava', -14.63333, 47.76667),
('Mandritsara', -15.83333, 48.81667),
('Amparafaravola', -17.58333, 48.21667),
('Andriamena', -17.6, 47.51667),
('Tsaratanana', -16.8, 47.65),
('Andranofasika', -16.65, 46.7),
('Ambato Boeny', -16.46667, 46.71667),
('Malaimbandy', -20.35, 45.58333),
('Fenoarivobe', -18.43333, 46.55),
('Fandriana', -20.23333, 47.38333),
('Ikalamavony', -21.15, 46.58333),
('Sambaina', -19.16667, 46.78333),
('Imerimandroso', -17.68333, 48.38333),
('Alakamisy Ambohimaha', -21.28333, 47.41667),
('Ambovombe Afovoany', -19.6, 46.73333),
('Antoetra', -20.78333, 47.16667),
('Ambohimanga-Rova', -18.76667, 47.56667),
('Amborovy', -15.66667, 46.35),
('Morombe', -21.75, 43.36667),
('Vohémar', -13.36667, 50.0),
('Ramena', -12.11667, 49.3),
('Ambatomainty', -17.68333, 46.66667),
('Kandreho', -16.8, 47.11667),
('Mahabo', -20.76667, 44.65),
('Arivonimamo', -19.0167, 47.1667),
('Miarinarivo', -18.9667, 46.9),
('Manjakandriana', -18.9167, 47.8),
('Brickaville', -18.8167, 49.0667),
('Analavory', -19.25, 46.75),
('Ankify', -13.5833, 48.2167),
('Ivato', -18.8, 47.4833),
('Ampanotokana', -18.6667, 47.1667),
('Aérodrome Sainte-Marie', -16.9, 49.9),
('Atsinanantsara', -16.9, 49.9167),
('Andoany', -13.4, 48.2667),
('Andilana', -13.35, 48.2),
('Ankadindratombo', -18.9, 47.5167),
('Ambohimanambola', -18.8833, 47.5333),
('Androrona', -13.0, 49.9),
('Marosakoa', -16.1, 46.7),
('Marovoay', -16.1, 46.6333),
('Ankerika', -14.1, 47.9),
('Lac Alaotra', -17.5, 48.5),
('Ilempona', -19.65, 47.35),
('Vohiparara', -21.2333, 47.3667),
('Talatamaty', -18.75, 47.45),
('Bevoay', -21.7, 43.4333),
('Ankorondrano', -18.8833, 47.5167),
('Parc national de Midongy du Sud', -23.7, 47.0333),
('Aérodrome Antsirabato', -14.9333, 50.25),
('Aéroport', -19.0333, 47.0667),
('Aéroport Fascene', -13.3167, 48.2),
('zone industrielle Ankorondrano', -18.8833, 47.5167),
('Andapa', -14.65, 49.65);

-- 2.2 Routes nationales officielles (source Wikipedia)
DROP TABLE IF EXISTS rn_officielles CASCADE;
CREATE TABLE rn_officielles (
    id SERIAL PRIMARY KEY,
    ref VARCHAR(10) NOT NULL UNIQUE,
    villes_principales TEXT NOT NULL,
    longueur_km NUMERIC(6,1),
    groupe CHAR(1) CHECK (groupe IN ('P', 'S', 'T')),
    villes_pour_spatial TEXT[]
);

INSERT INTO rn_officielles (ref, villes_principales, longueur_km, groupe, villes_pour_spatial) VALUES
('RN1',  'Antananarivo – Arivonimamo – Miarinarivo – Analavory – Tsiroanomandidy', 149, 'S',  ARRAY['Antananarivo', 'Tsiroanomandidy']),
('RN1b', 'Analavory – Ankadinondry Sakay – Tsiroanomandidy – Maintirano', 474, 'S',  ARRAY['Tsiroanomandidy', 'Maintirano']),
('RN2',  'Antananarivo – Manjakandriana – Moramanga – Brickaville – Toamasina', 349, 'P',  ARRAY['Antananarivo', 'Moramanga', 'Toamasina']),
('RN3',  'Antananarivo – Anjozorobe', 90, 'S',  ARRAY['Antananarivo', 'Anjozorobe']),
('RN3a', 'Lac Alaotra – Andilamena', 180, 'T',  ARRAY['Lac Alaotra', 'Andilamena']),
('RN3b', 'Sambava – Andapa', 106, 'T',  ARRAY['Sambava', 'Andapa']),
('RN4',  'Antananarivo – Ambondromamy – Mahajanga', 562, 'P',  ARRAY['Antananarivo', 'Ambondromamy', 'Mahajanga']),
('RN5',  'Toamasina – Maroantsetra', 402, 'S',  ARRAY['Toamasina', 'Maroantsetra']),
('RN5a', 'Ambilobe – Sambava – Antalaha – Marofinaritra', 414, 'S',  ARRAY['Ambilobe', 'Sambava', 'Antalaha']),
('RN6',  'Ambondromamy – Antsohihy – Antsiranana', 713, 'P',  ARRAY['Ambondromamy', 'Antsohihy', 'Antsiranana']),
('RN7',  'Antananarivo – Antsirabe – Ambositra – Fianarantsoa – Toliara', 920, 'P',  ARRAY['Antananarivo', 'Antsirabe', 'Ambositra', 'Fianarantsoa', 'Toliara']),
('RN8',  'Marofototra – Belon''i Tsiribihina – Bekopaka – Antsalova', 198, 'T',  ARRAY['Morondava', 'Bekopaka']),
('RN8a', 'Maintirano – Antsalova', 119, 'T',  ARRAY['Maintirano', 'Antsalova']),
('RN8b', 'Marosakoa – Marovoay – RN4', 26, 'T',  ARRAY['Marosakoa', 'Marovoay']),
('RN8c', 'RN1b – Ambatomainty, Kandreho – Maevatanana', 250, 'T',  ARRAY['Maevatanana', 'Kandreho', 'Ambatomainty']),
('RN9',  'Toliara – Mandabe – Mahabo', 350, 'T',  ARRAY['Toliara', 'Mandabe', 'Mahabo']),
('RN10', 'Andranovory – Ambovombe', 420, 'S',  ARRAY['Andranovory', 'Ambovombe']),
('RN11', 'Mahanoro – Mananjary', 173, 'T',  ARRAY['Mahanoro', 'Mananjary']),
('RN11a','Antsampanana – Mahanoro', 151, 'T',  ARRAY['Antsampanana', 'Mahanoro']),
('RN12', 'Irondro – Vangaindrano', 302, 'S',  ARRAY['Irondro', 'Vangaindrano']),
('RN12a','Tolagnaro – Manantenina – Vangaindrano', 256, 'T',  ARRAY['Tolagnaro', 'Manantenina', 'Vangaindrano']),
('RN13', 'Ihosy – Tolagnaro', 493, 'S',  ARRAY['Ihosy', 'Tolagnaro']),
('RN14', 'Ifanadiana – Ikongo', 92, 'T',  ARRAY['Ifanadiana', 'Ikongo']),
('RN15', 'Sakaraha – Beroroha', 247, 'T',  ARRAY['Sakaraha', 'Beroroha']),
('RN16', 'Analavoky – Iakora', 81, 'T',  ARRAY['Analavoky', 'Iakora']),
('RN17', 'Beraketa – Bekily', 42, 'T',  ARRAY['Beraketa', 'Bekily']),
('RN17a','Inanavy – Benenitra', 99, 'T',  ARRAY['Inanavy', 'Benenitra']),
('RN18', 'Vangaindrano – Parc national de Midongy du Sud', 132, 'T',  ARRAY['Vangaindrano', 'Parc national de Midongy du Sud']),
('RN19', 'Katsepy – Soalala – Maintirano', 547, 'T',  ARRAY['Katsepy', 'Soalala', 'Maintirano']),
('RN20', 'RN11a – Antanambao Manampotsy', 39, 'T',  ARRAY['Antananarivo', 'Antanambao Manampotsy']),
('RN21', 'Aérodrome Sainte-Marie – Ambodifotatra – Atsinanantsara', 50, 'S',  ARRAY['Ambodifotatra', 'Atsinanantsara']),
('RN22', 'Fenoarivo Atsinanana – Vavatenina', 38, 'T',  ARRAY['Fenoarivo Atsinanana', 'Vavatenina']),
('RN23', 'RN11a – Marolambo', 120, 'T',  ARRAY['Toamasina', 'Marolambo']),
('RN23a','Moramanga – Anosibe An''ala', 70, 'T',  ARRAY['Moramanga', 'Anosibe An''ala']),
('RN24', 'Mananjary – Vohilava', 45, 'T',  ARRAY['Mananjary', 'Vohilava']),
('RN25', 'Ambohimahasoa – Irondro – Mananjary', 161, 'S',  ARRAY['Ambohimahasoa', 'Irondro', 'Mananjary']),
('RN26', 'Ilempona – Antanifotsy', 3, 'T',  ARRAY['Ilempona', 'Antanifotsy']),
('RN27', 'Ihosy – Farafangana', 275, 'S',  ARRAY['Ihosy', 'Farafangana']),
('RN30', 'Madirofolo – Ankify', 17, 'S',  ARRAY['Madirofolo', 'Ankify']),
('RN30a','Andoany – Andilana (Nosy Be)', 28, 'S',  ARRAY['Andoany', 'Andilana']),
('RN31', 'Antsohihy – Bealanana', 129, 'T',  ARRAY['Antsohihy', 'Bealanana']),
('RN31a','Ankerika – Analalava', 71, 'T',  ARRAY['Ankerika', 'Analalava']),
('RN32', 'Antsohihy – Mandritsara', 200, 'S',  ARRAY['Antsohihy', 'Mandritsara']),
('RN33', 'Amparafaravola – Andriamena', 340, 'T',  ARRAY['Amparafaravola', 'Andriamena']),
('RN33a','Ambondromamy – Tsaratanana', 86, 'T',  ARRAY['Ambondromamy', 'Tsaratanana']),
('RN33b','Andranofasika – Ambato Boeny', 24, 'T',  ARRAY['Andranofasika', 'Ambato Boeny']),
('RN34', 'Antsirabe – Malaimbandy', 368, 'S',  ARRAY['Antsirabe', 'Malaimbandy']),
('RN35', 'Ivato – Morondava', 460, 'T',  ARRAY['Ivato', 'Morondava']),
('RN36', 'Ampanotokana – Fenoarivobe', 119, 'T',  ARRAY['Ampanotokana', 'Fenoarivobe']),
('RN41', 'Ambositra – Fandriana', 41, 'S',  ARRAY['Ambositra', 'Fandriana']),
('RN42', 'Fianarantsoa – Isorana – Ikalamavony', 98, 'T',  ARRAY['Fianarantsoa', 'Ikalamavony']),
('RN43', 'Analavory – Sambaina', 133, 'S',  ARRAY['Analavory', 'Sambaina']),
('RN44', 'Moramanga – Imerimandroso', 228, 'S',  ARRAY['Moramanga', 'Imerimandroso']),
('RN45', 'Alakamisy Ambohimaha – Vohiparara', 23, 'S',  ARRAY['Alakamisy Ambohimaha', 'Vohiparara']),
('RN46', 'RN7 – Ambovombe Afovoany', 19, 'T',  ARRAY['Ambovombe Afovoany', 'Antananarivo']),
('RN47', 'Ivato – Antoetra', 25, 'T',  ARRAY['Ivato', 'Antoetra']),
('RN51', 'RN3 – Ambohimanga-Rova', 5, 'T',  ARRAY['Ambohimanga-Rova', 'Antananarivo']),
('RN52', 'Talatamaty – Ivato', 6, 'S',  ARRAY['Talatamaty', 'Ivato']),
('RN53', 'Antalaha – Aérodrome Antsirabato', 15, 'T',  ARRAY['Antalaha', 'Aérodrome Antsirabato']),
('RN54', 'Mahajanga – Amborovy', 8, 'T',  ARRAY['Mahajanga', 'Amborovy']),
('RN55', 'Bevoay – Morombe', 78, 'T',  ARRAY['Bevoay', 'Morombe']),
('RN56', 'Arivonimamo – Aéroport', 3, 'T',  ARRAY['Arivonimamo', 'Aéroport']),
('RN57', 'Andoany – Aéroport Fascene (Nosy Be)', 11, NULL, ARRAY['Andoany', 'Aéroport Fascene']),
('RN58a','Liaison RN4 – RN7 sud-ouest Antananarivo', 16, NULL, ARRAY['Antananarivo', 'Antsirabe']),
('RN58b','Ankadindratombo – Ambohimanambola', 7, 'T',  ARRAY['Ankadindratombo', 'Ambohimanambola']),
('RN59a','Androrona – Vohémar', 4, 'T',  ARRAY['Androrona', 'Vohémar']),
('RN59b','Antsiranana – Ramena', 19, 'T',  ARRAY['Antsiranana', 'Ramena']),
('RN60', 'Liaison RN2 – RN7 sud-est Antananarivo', 15, NULL, ARRAY['Antananarivo', 'Toamasina']),
('RN65', 'Liaison RN2, RN3 – zone industrielle Ankorondrano', 8, 'S',  ARRAY['Ankorondrano', 'Antananarivo']);

-- ============================================================
-- 3. Routes nationales (table créée par ogr2ogr)
--    Supporte l'import direct ou via staging_rn
--    Détecte automatiquement le nom de la colonne géométrique
-- ============================================================
DO $$
DECLARE
    geom_col varchar;
BEGIN
    -- Si routes_nationales n'existe pas, essayer depuis staging_rn
    IF NOT EXISTS (SELECT 1 FROM information_schema.tables WHERE table_name = 'routes_nationales') THEN
        IF EXISTS (SELECT 1 FROM information_schema.tables WHERE table_name = 'staging_rn') THEN
            CREATE TABLE routes_nationales AS
            SELECT fid, name, highway, adm1_name, adm2_name, geom
            FROM staging_rn;
        ELSE
            RAISE EXCEPTION 'Table routes_nationales introuvable. Importez d''abord le GPKG (voir README.md)';
        END IF;
    END IF;

    -- Ajouter ref et ref_source
    ALTER TABLE routes_nationales ADD COLUMN IF NOT EXISTS ref VARCHAR(10);
    ALTER TABLE routes_nationales ADD COLUMN IF NOT EXISTS ref_source VARCHAR(20);

    -- Ajouter id SERIAL si pas déjà présent
    IF NOT EXISTS (SELECT 1 FROM information_schema.columns
                   WHERE table_name = 'routes_nationales' AND column_name = 'id'
                     AND is_identity = 'NO') THEN
        -- Vérifier si une colonne id existe déjà
        IF EXISTS (SELECT 1 FROM information_schema.columns
                   WHERE table_name = 'routes_nationales' AND column_name = 'id') THEN
            ALTER TABLE routes_nationales ALTER COLUMN id TYPE integer USING id::integer;
            ALTER TABLE routes_nationales ALTER COLUMN id SET NOT NULL;
        ELSE
            ALTER TABLE routes_nationales ADD COLUMN id SERIAL;
        END IF;
    END IF;

    -- Ajouter clé primaire
    IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'routes_nationales_pkey') THEN
        ALTER TABLE routes_nationales ADD PRIMARY KEY (id);
    END IF;

    -- Détecter et renommer la colonne géométrique si nécessaire
    SELECT column_name INTO geom_col FROM information_schema.columns
    WHERE table_name = 'routes_nationales'
      AND udt_name IN ('geometry', 'geography')
      AND column_name != 'id'
    LIMIT 1;

    IF geom_col IS NULL THEN
        RAISE WARNING 'Aucune colonne géométrique trouvée dans routes_nationales. Import invalide.';
    ELSIF geom_col != 'geom' THEN
        EXECUTE format('ALTER TABLE routes_nationales RENAME COLUMN %I TO geom', geom_col);
    END IF;

    -- Index spatial
    IF geom_col IS NOT NULL THEN
        CREATE INDEX IF NOT EXISTS idx_routes_nationales_geom ON routes_nationales USING GIST (geom);
    END IF;
END $$;

-- ============================================================
-- 4. Création de la table poi (depuis staging_poi ou direct)
-- ============================================================
DO $$
DECLARE
    geom_col varchar;
BEGIN
    -- Cas 1 : table poi existe déjà
    IF EXISTS (SELECT 1 FROM information_schema.tables WHERE table_name = 'poi') THEN
        -- Vérifier colonne type
        IF NOT EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name = 'poi' AND column_name = 'type') THEN
            IF EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name = 'poi' AND column_name = 'amenity') THEN
                ALTER TABLE poi RENAME COLUMN amenity TO type;
            END IF;
        END IF;
        -- Détecter colonne géométrique
        SELECT column_name INTO geom_col FROM information_schema.columns
        WHERE table_name = 'poi' AND udt_name IN ('geometry', 'geography') LIMIT 1;
        IF geom_col IS NOT NULL AND geom_col != 'geom' THEN
            EXECUTE format('ALTER TABLE poi RENAME COLUMN %I TO geom', geom_col);
        END IF;
    -- Cas 2 : staging_poi existe
    ELSIF EXISTS (SELECT 1 FROM information_schema.tables WHERE table_name = 'staging_poi') THEN
        CREATE TABLE poi AS
        SELECT fid, name, amenity AS type, addr_street, addr_city, opening_hours, geom
        FROM staging_poi
        WHERE amenity IN ('restaurant', 'pharmacy', 'fuel');
    -- Cas 3 : créer vide
    ELSE
        CREATE TABLE poi (
            fid integer,
            name varchar,
            type varchar,
            addr_street varchar,
            addr_city varchar,
            opening_hours varchar,
            geom geometry(Geometry, 4326)
        );
    END IF;

    -- Index spatial
    IF EXISTS (SELECT 1 FROM information_schema.columns WHERE table_name = 'poi' AND column_name = 'geom') THEN
        CREATE INDEX IF NOT EXISTS idx_poi_geom ON poi USING GIST (geom);
    END IF;
END $$;

-- ============================================================
-- 5. Assignation des ref RN par correspondance de nom OSM
-- ============================================================
UPDATE routes_nationales SET ref = 'RN7', ref_source = 'name'
WHERE ref IS NULL AND (
    name ILIKE '%Route Nationale 7%' OR
    name ILIKE '%Route Nationale7%' OR
    name ILIKE '%RN7%'
);

UPDATE routes_nationales SET ref = 'RN6', ref_source = 'name'
WHERE ref IS NULL AND (name ILIKE '%RN6%' OR name ILIKE '%N6%' OR name ILIKE '%National Road Number 6%');

UPDATE routes_nationales SET ref = 'RN4', ref_source = 'name'
WHERE ref IS NULL AND (name ILIKE '%National Road Number 4%' OR name ILIKE '%RN4%');

UPDATE routes_nationales SET ref = 'RN3', ref_source = 'name'
WHERE ref IS NULL AND name ILIKE '%(RN3)%';

UPDATE routes_nationales SET ref = 'RN2', ref_source = 'name'
WHERE ref IS NULL AND name ILIKE '%(RN2)%';

UPDATE routes_nationales SET ref = 'RN8', ref_source = 'name'
WHERE ref IS NULL AND (name ILIKE '%RN 8%' OR name ILIKE '%RN8%');

-- ============================================================
-- 6. Assignation des ref RN par matching spatial (corridors)
--    Corridor de 10 km entre chaque paire de villes,
--    priorité aux RN majeures (RN1/2/4/5/6/7) puis aux plus
--    longues pour éviter les conflits entre corridors.
--    Dernier recours: buffer 30 km pour les RN sans segment.
-- ============================================================
UPDATE routes_nationales SET ref = NULL, ref_source = NULL WHERE ref_source = 'spatial';

DROP TABLE IF EXISTS _rn_corridors;
CREATE TEMP TABLE _rn_corridors (ref VARCHAR(10), nb_cities int, prio int, geom geometry(Geometry, 4326));

INSERT INTO _rn_corridors (ref, nb_cities, prio, geom)
SELECT o.ref, array_length(villes_pour_spatial, 1),
       CASE WHEN o.ref IN ('RN2','RN4','RN6','RN7','RN1','RN5') THEN 99
            ELSE array_length(villes_pour_spatial, 1)
       END,
       ST_Buffer(ST_MakeLine(points.geom ORDER BY pos)::geography, 10000)::geometry
FROM rn_officielles o
CROSS JOIN LATERAL (
    SELECT ST_SetSRID(ST_MakePoint(v.lng, v.lat), 4326) AS geom, pos
    FROM unnest(o.villes_pour_spatial) WITH ORDINALITY AS t(vname, pos)
    JOIN villes v ON v.nom = t.vname
) points
WHERE array_length(villes_pour_spatial, 1) >= 2
GROUP BY o.ref, o.villes_pour_spatial, o.ref;

CREATE INDEX ON _rn_corridors USING GIST (geom);

UPDATE routes_nationales rn
SET ref = best.ref, ref_source = 'spatial'
FROM (
    SELECT DISTINCT ON (r.id) r.id, c.ref
    FROM routes_nationales r
    JOIN _rn_corridors c ON ST_Intersects(r.geom, c.geom)
    ORDER BY r.id, c.prio DESC, c.ref
) best
WHERE rn.id = best.id AND rn.ref IS NULL;

-- Buffer 30 km pour les RN sans aucun segment
DO $$
DECLARE
    rec RECORD;
    line geometry;
    n int;
BEGIN
    FOR rec IN SELECT * FROM rn_officielles
               WHERE array_length(villes_pour_spatial, 1) >= 2
               ORDER BY ref
    LOOP
        SELECT COUNT(*) INTO n FROM routes_nationales WHERE ref = rec.ref;
        IF n = 0 THEN
            WITH points AS (
                SELECT array_agg(ST_SetSRID(ST_MakePoint(v.lng, v.lat), 4326) ORDER BY pos) AS geoms
                FROM unnest(rec.villes_pour_spatial) WITH ORDINALITY AS t(vname, pos)
                JOIN villes v ON v.nom = t.vname
            )
            SELECT ST_MakeLine(geoms) INTO line FROM points;

            IF line IS NOT NULL THEN
                UPDATE routes_nationales rn
                SET ref = rec.ref, ref_source = 'spatial'
                WHERE rn.ref IS NULL
                  AND ST_Intersects(rn.geom, ST_Buffer(line::geography, 30000)::geometry);
            END IF;
        END IF;
    END LOOP;
END $$;

-- ============================================================
-- 7. Création de la vue matérialisée des POIs
--    Buffer de 1 km autour des segments routiers
-- ============================================================
DROP MATERIALIZED VIEW IF EXISTS pois_autour_rn CASCADE;
CREATE MATERIALIZED VIEW pois_autour_rn AS
SELECT DISTINCT ON (p.fid)
    p.fid, p.name AS poi_nom, p.type AS poi_type,
    p.addr_city AS ville, p.addr_street AS rue,
    r.ref AS rn_ref, r.highway AS type_route,
    ROUND(ST_Distance(r.geom::geography, p.geom::geography)::numeric, 1) AS distance_m,
    ST_X(ST_Centroid(p.geom)) AS lng, ST_Y(ST_Centroid(p.geom)) AS lat
FROM poi p
JOIN routes_nationales r ON ST_DWithin(r.geom, p.geom, 0.01)
WHERE p.type IN ('restaurant', 'pharmacy', 'fuel') AND r.ref IS NOT NULL
ORDER BY p.fid, ST_Distance(r.geom, p.geom);

CREATE INDEX ON pois_autour_rn (poi_type);
CREATE INDEX ON pois_autour_rn (rn_ref);

COMMENT ON MATERIALIZED VIEW pois_autour_rn IS 'POIs (restaurants, pharmacies, stations) à moins de 1 km des RN officielles';

-- ============================================================
-- 8. Rapport final
-- ============================================================
SELECT '=== SEGMENTS PAR RN ===' AS info;
SELECT o.ref, COUNT(r.id) AS nb_seg,
       ROUND(SUM(ST_Length(r.geom::geography)/1000)::numeric,1) AS km
FROM rn_officielles o
LEFT JOIN routes_nationales r ON r.ref = o.ref
GROUP BY o.ref
ORDER BY o.ref;

SELECT '=== SANS REF ===' AS info;
SELECT COUNT(*) AS sans_ref FROM routes_nationales WHERE ref IS NULL;

SELECT '=== POIs PAR TYPE ===' AS info;
SELECT poi_type, COUNT(*) AS nb FROM pois_autour_rn GROUP BY poi_type ORDER BY poi_type;

SELECT '=== POIs PAR RN (top 20) ===' AS info;
SELECT r.ref AS rn, COUNT(p.poi_nom) AS pois
FROM rn_officielles r
LEFT JOIN pois_autour_rn p ON LOWER(p.rn_ref) = LOWER(r.ref)
GROUP BY r.ref
ORDER BY COUNT(p.poi_nom) DESC
LIMIT 20;

-- Nettoyage
DROP TABLE IF EXISTS _rn_corridors;

COMMIT;
