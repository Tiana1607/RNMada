<?php

namespace App\Controllers;

use CodeIgniter\Database\ConnectionInterface;

class Poi extends BaseController
{
    protected ConnectionInterface $db;

    public function __construct()
    {
        $this->db = db_connect(); // Connexion PostgreSQL
    }

    // Affiche la page Leaflet
    public function index(): string
    {
        return view('poi_list');
    }

    // JSON des POIs filtrés par type et/ou RN
    public function listJson(): \CodeIgniter\HTTP\Response
    {
        $type = $this->request->getGet('type');
        $rnRef = $this->request->getGet('rn');

        $sql = "SELECT fid, poi_nom AS name, poi_type AS type, ville AS addr_city,
                       rn_ref, type_route AS type_rn, distance_m, lng, lat
                FROM pois_autour_rn
                WHERE 1=1";

        $bindings = [];

        if ($type && in_array($type, ['restaurant', 'pharmacy', 'fuel'])) {
            $sql .= " AND poi_type = ?";
            $bindings[] = $type;
        }

        if ($rnRef) {
            $sql .= " AND LOWER(rn_ref) = LOWER(?)"; // Case insensitive
            $bindings[] = $rnRef;
        }

        $sql .= " ORDER BY poi_type, poi_nom NULLS LAST";

        return $this->response->setJSON(
            $this->db->query($sql, $bindings)->getResultArray()
        );
    }

    // JSON de la liste des RN officielles
    public function refsJson(): \CodeIgniter\HTTP\Response
    {
        return $this->response->setJSON(
            $this->db->query("SELECT ref, villes_principales, longueur_km, groupe FROM rn_officielles ORDER BY ref")->getResultArray()
        );
    }

    // JSON de la liste des villes pour le départ / arrivée
    public function citiesJson(): \CodeIgniter\HTTP\Response
    {
        return $this->response->setJSON(
            $this->db->query("SELECT nom, lat, lng FROM villes ORDER BY nom")->getResultArray()
        );
    }

    // JSON des waypoints (villes) d'une RN pour OSRM
    public function routeJson(): \CodeIgniter\HTTP\Response
    {
        $rnRef = $this->request->getGet('rn');
        if (!$rnRef) return $this->response->setJSON(null);

        try {
            // Récupère les villes principales depuis rn_officielles
            $row = $this->db->query(
                "SELECT villes_principales FROM rn_officielles WHERE LOWER(ref) = LOWER(?)",
                [$rnRef]
            )->getRow();

            if (!$row || !$row->villes_principales)
                return $this->response->setJSON(['error' => 'no cities found']);

            // Découpe le séparateur "–" puis les virgules
            $tokens = preg_split('/[–,]+/', $row->villes_principales);
            $cityNames = [];
            foreach ($tokens as $t) {
                $t = trim($t);
                $t = preg_replace('/\([^)]*\)/', '', $t); // Supprime (Nosy Be) etc.
                $t = trim($t);
                if ($t === '' || preg_match('/^Liaison\b/i', $t)) continue;
                // Saute les tokens qui ne sont qu'un ref de RN (ex: "RN4")
                if (preg_match('/^RN\d+$/', $t)) continue;
                // Extrait le dernier mot si la chaîne commence par un ref RN (ex: "sou-ouest Antananarivo")
                $words = explode(' ', $t);
                if (count($words) > 1 && preg_match('/^RN\d+/i', $words[0])) {
                    $t = end($words); // Prend "Antananarivo"
                }
                $cityNames[] = $t;
            }
            $cityNames = array_values(array_unique($cityNames));

            // Cherche les coordonnées GPS dans la table villes
            $ph = implode(',', array_fill(0, count($cityNames), '?'));
            $coords = $this->db->query(
                "SELECT nom, lat, lng FROM villes WHERE nom IN ($ph)", $cityNames
            )->getResultArray();

            $coordMap = [];
            foreach ($coords as $c)
                $coordMap[$c['nom']] = ['lat' => (float)$c['lat'], 'lng' => (float)$c['lng']];

            // Récupère le ref exact (cas préservé)
            $dbRef = $this->db->query(
                "SELECT ref FROM rn_officielles WHERE LOWER(ref) = LOWER(?)", [$rnRef]
            )->getRow()->ref ?? strtoupper($rnRef);

            // Construit la liste ordonnée des waypoints
            $waypoints = [];
            foreach ($cityNames as $name)
                if (isset($coordMap[$name]))
                    $waypoints[] = $coordMap[$name];

            // Fallback: si < 2 villes, ajoute un segment OSM ou une ville voisine
            if (count($waypoints) < 2) {
                $pt = $this->db->query(
                    "SELECT ST_X(ST_StartPoint(ST_GeometryN(geom, 1))) AS lng,
                            ST_Y(ST_StartPoint(ST_GeometryN(geom, 1))) AS lat
                     FROM routes_nationales WHERE LOWER(ref) = LOWER(?) LIMIT 1",
                    [$rnRef]
                )->getRow();
                if ($pt && $pt->lng && $pt->lat) {
                    $p = ['lat' => (float)$pt->lat, 'lng' => (float)$pt->lng];
                    if (count($waypoints) === 0) $waypoints[] = $p;
                    $waypoints[] = $p;
                }
            }
            // Dernier recours: duplique la ville trouvée avec un petit décalage
            if (count($waypoints) < 2) {
                $wp = $waypoints[0] ?? null;
                if ($wp) {
                    $waypoints[] = ['lat' => $wp['lat'] + 0.1, 'lng' => $wp['lng']];
                } else {
                    return $this->response->setJSON(['error' => 'could not locate cities']);
                }
            }

            return $this->response->setJSON([
                'ref' => $dbRef,
                'waypoints' => $waypoints,
                'start' => $waypoints[0],
                'end' => $waypoints[count($waypoints) - 1],
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }
}
