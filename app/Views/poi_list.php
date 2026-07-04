<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POIs autour des Routes Nationales - Madagascar</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f5f5; color: #333; }
        .header { background: #1a3a5c; color: white; padding: 1.5rem 2rem; }
        .header h1 { font-size: 1.5rem; font-weight: 600; }
        .header p { font-size: 0.9rem; opacity: 0.85; margin-top: 0.25rem; }
        .container { max-width: 1400px; margin: 0 auto; display: flex; gap: 1rem; padding: 1rem; }
        #map { flex: 1; height: calc(100vh - 120px); border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .sidebar { width: 480px; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; flex-direction: column; overflow: hidden; }
        .sidebar-header { padding: 1rem; border-bottom: 1px solid #eee; display: flex; flex-direction: column; gap: 0.9rem; }
        .planner { background: #f8fbff; border: 1px solid #dbe8f6; border-radius: 8px; padding: 0.85rem; }
        .planner-title { font-size: 0.82rem; font-weight: 700; color: #1a3a5c; margin-bottom: 0.55rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .planner-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; }
        .planner-grid input { width: 100%; padding: 0.45rem 0.55rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; }
        .planner-grid button { padding: 0.45rem 0.7rem; border: 1px solid transparent; border-radius: 6px; cursor: pointer; font-size: 0.85rem; font-weight: 600; }
        .planner-grid .primary-btn { grid-column: 1 / span 1; background: #1a3a5c; color: white; }
        .planner-grid .ghost-btn { grid-column: 2 / span 1; background: white; color: #1a3a5c; border-color: #cbd5e1; }
        .route-note { margin-top: 0.55rem; font-size: 0.78rem; color: #5b6470; line-height: 1.35; }
        .filters { display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; }
        .filters button { padding: 0.4rem 0.8rem; border: 1px solid #ddd; border-radius: 4px; background: white; cursor: pointer; font-size: 0.8rem; }
        .filters button.active { background: #1a3a5c; color: white; border-color: #1a3a5c; }
        .filters button:hover:not(.active) { background: #e8eef4; }
        .filters input { padding: 0.4rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.8rem; width: 160px; }
        .clear-btn { background: none; border: none; cursor: pointer; color: #999; font-size: 1rem; padding: 0.2rem; line-height: 1; }
        .clear-btn:hover { color: #333; }
        .leaflet-routing-container { display: none; }
        .stats { display: flex; gap: 1rem; flex-wrap: wrap; padding: 0.75rem 1rem; border-bottom: 1px solid #eee; font-size: 0.85rem; }
        .stats span { display: flex; align-items: center; gap: 0.3rem; }
        .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
        .dot.restaurant { background: #e74c3c; }
        .dot.pharmacy { background: #2ecc71; }
        .dot.fuel { background: #f39c12; }
        .dot.route { background: #d94848; }
        .list { flex: 1; overflow-y: auto; }
        .list table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
        .list th { position: sticky; top: 0; background: #f8f9fa; text-align: left; padding: 0.4rem; border-bottom: 2px solid #dee2e6; font-size: 0.75rem; z-index: 1; }
        .list td { padding: 0.3rem 0.4rem; border-bottom: 1px solid #eee; cursor: pointer; vertical-align: top; }
        .list tr:hover { background: #f0f4f8; }
        .list tr.on-route { background: #fff6e6; }
        .list tr.on-route:hover { background: #ffefc8; }
        .list tr.off-route { opacity: 0.45; }
        .badge { display: inline-block; padding: 0.15rem 0.4rem; border-radius: 3px; font-size: 0.65rem; font-weight: 600; text-transform: uppercase; }
        .badge.restaurant { background: #fce4e4; color: #c0392b; }
        .badge.pharmacy { background: #d5f5e3; color: #1e8449; }
        .badge.fuel { background: #fef5e7; color: #b7950b; }
        .badge.rn { background: #e8daef; color: #6c3483; }
        .badge.route { background: #fbe5e5; color: #a83232; }
        .badge.muted { background: #edf2f7; color: #64748b; }
        .subtitle { font-size: 0.75rem; color: #888; margin-top: 0.3rem; }
        .filter-row { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }
        .empty-state { padding: 1rem; color: #64748b; font-size: 0.85rem; }
        .pagination { display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.6rem 1rem; border-top: 1px solid #eee; background: #f8f9fa; font-size: 0.8rem; flex-shrink: 0; }
        .page-btn { padding: 0.3rem 0.7rem; border: 1px solid #cbd5e1; border-radius: 4px; background: white; cursor: pointer; font-size: 0.78rem; }
        .page-btn:disabled { opacity: 0.4; cursor: default; }
        .page-btn:hover:not(:disabled) { background: #e8eef4; }
        #page-info { font-weight: 600; color: #1a3a5c; font-size: 0.8rem; }
        #search-input { padding: 0.4rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.8rem; width: 140px; }
        .checkpoint { background: #fff8f0; border: 1px solid #f0dcc0; border-radius: 8px; padding: 0.7rem; }
        .checkpoint-title { font-size: 0.82rem; font-weight: 700; color: #a85d00; margin-bottom: 0.45rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .checkpoint-row { display: flex; gap: 0.4rem; margin-bottom: 0.35rem; align-items: center; flex-wrap: wrap; }
        .checkpoint-row input[type="text"] { flex: 1; min-width: 0; padding: 0.4rem 0.55rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; }
        .checkpoint-row input[type="number"] { width: 80px; padding: 0.4rem 0.55rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; }
        .checkpoint-row select { padding: 0.35rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.8rem; background: white; }
        .cp-btn { padding: 0.4rem 0.7rem; border: 1px solid transparent; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 600; background: #a85d00; color: white; }
        .cp-btn.ghost { background: white; color: #a85d00; border-color: #cbd5e1; }
        .cp-btn:hover { opacity: 0.85; }
        .checkpoint-note { font-size: 0.75rem; color: #8a6d3b; line-height: 1.35; margin-top: 0.1rem; }
    </style>
</head>
<body>
    <div class="header">
        <h1>POIs autour des Routes Nationales de Madagascar</h1>
        <p>Restaurants, pharmacies et stations-services situés à moins de 500 m des RN officielles, avec surlignage des points proches d'un trajet départ-arrivée</p>
    </div>

    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="planner">
                    <div class="planner-title">Itinéraire départ-arrivée</div>
                    <div class="planner-grid">
                        <input id="start-input" type="text" list="city-datalist" placeholder="Départ" autocomplete="off">
                        <input id="end-input" type="text" list="city-datalist" placeholder="Arrivée" autocomplete="off">
                        <button type="button" class="primary-btn" onclick="buildTripRoute()">Tracer</button>
                        <button type="button" class="ghost-btn" onclick="clearTripRoute()">Effacer</button>
                    </div>
                    <datalist id="city-datalist"></datalist>
                    <div class="route-note" id="route-note">Saisis deux villes pour tracer un trajet et surligner les restaurants, pharmacies et stations proches de la route.</div>
                </div>
                <div class="filter-row">
                    <div class="filters">
                        <button onclick="filter('all', event)" class="active">Tous</button>
                        <button onclick="filter('restaurant', event)">Restaurants</button>
                        <button onclick="filter('pharmacy', event)">Pharmacies</button>
                        <button onclick="filter('fuel', event)">Stations</button>
                    </div>
                    <input id="search-input" type="text" placeholder="Rechercher par nom..." autocomplete="off">
                    <input id="rn-input" type="text" list="rn-datalist" placeholder="Tapez une RN..." autocomplete="off">
                    <datalist id="rn-datalist">
                        <option value="">Toutes les RN</option>
                    </datalist>
                    <button class="clear-btn" onclick="document.getElementById('rn-input').value='';setRN('');document.getElementById('rn-input').focus()" title="Effacer">✕</button>
                </div>
                <div class="checkpoint" id="checkpoint-section">
                    <div class="checkpoint-title">Point de repère</div>
                    <div class="checkpoint-row">
                        <input id="cp-city" type="text" list="city-datalist" placeholder="Ville..." autocomplete="off">
                        <input id="cp-radius" type="number" value="500" min="1" placeholder="Rayon">
                        <select id="cp-unit">
                            <option value="m">m</option>
                            <option value="km">km</option>
                        </select>
                    </div>
                    <div class="checkpoint-row">
                        <button class="cp-btn" onclick="searchCheckpoint()">Rechercher</button>
                        <button class="cp-btn ghost" onclick="toggleMapClickMode()">📍 Carte</button>
                        <button class="clear-btn" onclick="clearCheckpoint()" title="Effacer">✕</button>
                    </div>
                    <div class="checkpoint-note" id="cp-note">Choisis un lieu ou clique sur la carte.</div>
                </div>
            </div>
            <div class="stats" id="stats"></div>
            <div class="list" id="list-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Type</th>
                            <th>Ville</th>
                            <th>RN</th>
                            <th id="dist-header">Dist.</th>
                        </tr>
                    </thead>
                    <tbody id="poi-list"></tbody>
                </table>
            </div>
            <div class="pagination" id="pagination">
                <button class="page-btn" id="prev-page" disabled>◀ Préc.</button>
                <span id="page-info">Page 1 / 1</span>
                <button class="page-btn" id="next-page" disabled>Suiv. ▶</button>
            </div>
        </div>
        <div id="map"></div>
    </div>

    <script>
        const API = {
            refs: <?= json_encode(site_url('pois/refs')) ?>,
            json: <?= json_encode(site_url('pois/json')) ?>,
            route: <?= json_encode(site_url('pois/route')) ?>,
            cities: <?= json_encode(site_url('pois/cities')) ?>,
        };

        const ROUTE_THRESHOLD_METERS = 1000;
        const EARTH_RADIUS_METERS = 6371000;

        const map = L.map('map').setView([-18.9, 47.5], 6);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> contributors'
        }).addTo(map);

        map.on('click', function (e) {
            if (!mapClickMode) return;
            const radius = parseFloat(document.getElementById('cp-radius').value) || 500;
            const unit = document.getElementById('cp-unit').value;
            const radiusMeters = unit === 'km' ? radius * 1000 : radius;
            setCheckpoint(e.latlng.lat, e.latlng.lng, radiusMeters);
            document.getElementById('cp-city').value = `${e.latlng.lat.toFixed(4)}, ${e.latlng.lng.toFixed(4)}`;
            document.getElementById('cp-note').textContent = `Point: ${e.latlng.lat.toFixed(4)}, ${e.latlng.lng.toFixed(4)}, rayon: ${radius} ${unit}`;
            mapClickMode = false;
            map.getContainer().style.cursor = '';
        });

        const CheckpointButton = L.Control.extend({
            options: { position: 'topleft' },
            onAdd: function () {
                const btn = L.DomUtil.create('button', 'leaflet-bar leaflet-control');
                btn.innerHTML = '📍';
                btn.title = 'Définir un point de repère sur la carte';
                btn.style.width = '34px';
                btn.style.height = '34px';
                btn.style.fontSize = '18px';
                btn.style.cursor = 'pointer';
                btn.style.background = 'white';
                btn.style.display = 'flex';
                btn.style.alignItems = 'center';
                btn.style.justifyContent = 'center';
                btn.onclick = function () { toggleMapClickMode(); };
                return btn;
            }
        });
        new CheckpointButton().addTo(map);

        let markers = L.layerGroup().addTo(map);
        let currentType = 'all';
        let currentRN = '';
        let rnRoutingControl = null;
        let tripRoutingControl = null;
        let tripRouteCoordinates = [];
        let tripRouteActive = false;
        let currentPois = [];
        let currentCities = [];
        let cityLookup = new Map();
        let loadPoisTimer = null;
        let loadPoisRequestId = 0;
        let currentPage = 1;
        const PAGE_SIZE = 20;
        let searchTerm = '';
        let checkpointActive = false;
        let checkpointLat = null;
        let checkpointLng = null;
        let checkpointRadius = 500;
        let checkpointMarker = null;
        let checkpointCircle = null;
        let mapClickMode = false;
        const colors = { restaurant: '#e74c3c', pharmacy: '#2ecc71', fuel: '#f39c12' };
        const labels = { restaurant: 'Restaurant', pharmacy: 'Pharmacie', fuel: 'Station' };

        function createPoiMarker(lat, lng, type, isOnRoute) {
            return L.circleMarker([lat, lng], {
                radius: isOnRoute ? 8 : 5,
                color: isOnRoute ? '#ffffff' : '#ffffff',
                weight: isOnRoute ? 3 : 2,
                opacity: 1,
                fillColor: colors[type] || '#999',
                fillOpacity: isOnRoute ? 0.98 : 0.85
            });
        }

        function normalizeText(value) {
            return (value || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .trim()
                .toLowerCase();
        }

        function setRouteMessage(message) {
            document.getElementById('route-note').textContent = message;
        }

        function loadRoute(rn) {
            if (rnRoutingControl) { map.removeControl(rnRoutingControl); rnRoutingControl = null; }
            if (!rn) return;
            fetch(API.route + '?rn=' + encodeURIComponent(rn))
                .then(r => r.json())
                .then(data => {
                    if (!data || !data.waypoints || data.waypoints.length < 2) return;
                    const waypoints = data.waypoints.map(w => L.latLng(w.lat, w.lng));
                    rnRoutingControl = L.Routing.control({
                        waypoints: waypoints,
                        routeWhileDragging: true,
                        router: L.Routing.osrmv1({ serviceUrl: 'https://router.project-osrm.org/route/v1' }),
                        lineOptions: { styles: [{ color: '#ff0000', opacity: 0.7, weight: 5 }] },
                        show: false,
                        addWaypoints: false,
                        fitSelectedRoutes: true,
                        showAlternatives: false,
                        draggableWaypoints: false
                    }).addTo(map);
                });
        }

        function loadRefs() {
            fetch(API.refs)
                .then(r => r.json())
                .then(refs => {
                    refs.sort((a, b) => a.ref.localeCompare(b.ref));
                    window._rnRefs = refs;
                    const dl = document.getElementById('rn-datalist');
                    dl.innerHTML = '<option value="">Toutes les RN</option>';
                    refs.forEach(r => {
                        const opt = document.createElement('option');
                        opt.value = r.ref;
                        opt.textContent = r.ref + ' (' + r.groupe + ', ' + r.longueur_km + ' km)';
                        dl.appendChild(opt);
                    });
                    loadPois();
                });
        }

        function loadCities() {
            fetch(API.cities)
                .then(r => r.json())
                .then(cities => {
                    currentCities = Array.isArray(cities) ? cities : [];
                    cityLookup = new Map();
                    const dl = document.getElementById('city-datalist');
                    dl.innerHTML = '';
                    currentCities.forEach(city => {
                        const normalized = normalizeText(city.nom);
                        cityLookup.set(normalized, city);

                        const opt = document.createElement('option');
                        opt.value = city.nom;
                        dl.appendChild(opt);
                    });
                });
        }

        function scheduleLoadPois(delayMs = 0) {
            if (loadPoisTimer) {
                clearTimeout(loadPoisTimer);
                loadPoisTimer = null;
            }

            if (delayMs > 0) {
                loadPoisTimer = setTimeout(() => {
                    loadPoisTimer = null;
                    loadPois();
                }, delayMs);
                return;
            }

            loadPois();
        }

        function loadPois() {
            const requestId = ++loadPoisRequestId;
            let url = API.json + '?';
            if (currentType !== 'all') url += 'type=' + currentType + '&';
            if (currentRN) url += 'rn=' + currentRN;
            fetch(url)
                .then(r => r.json())
                .then(pois => {
                    if (requestId !== loadPoisRequestId) return;
                    render(pois);
                })
                .catch(() => {
                    if (requestId !== loadPoisRequestId) return;
                    currentPois = [];
                    markers.clearLayers();
                    document.getElementById('poi-list').innerHTML = '<tr><td colspan="5" class="empty-state">Impossible de charger les points pour le moment.</td></tr>';
                    document.getElementById('stats').innerHTML = '<span style="font-weight:600">Chargement en erreur</span>';
                });
        }

        function distancePointToSegmentMeters(pointLat, pointLng, startLat, startLng, endLat, endLng) {
            const referenceLat = pointLat * Math.PI / 180;
            const toXY = (lat, lng) => {
                const x = EARTH_RADIUS_METERS * lng * Math.PI / 180 * Math.cos(referenceLat);
                const y = EARTH_RADIUS_METERS * lat * Math.PI / 180;
                return [x, y];
            };

            const [px, py] = toXY(pointLat, pointLng);
            const [x1, y1] = toXY(startLat, startLng);
            const [x2, y2] = toXY(endLat, endLng);
            const dx = x2 - x1;
            const dy = y2 - y1;

            if (dx === 0 && dy === 0) {
                return Math.hypot(px - x1, py - y1);
            }

            const t = Math.max(0, Math.min(1, ((px - x1) * dx + (py - y1) * dy) / (dx * dx + dy * dy)));
            const closestX = x1 + t * dx;
            const closestY = y1 + t * dy;
            return Math.hypot(px - closestX, py - closestY);
        }

        function distancePointToRouteMeters(pointLat, pointLng, routeCoordinates) {
            if (!routeCoordinates || routeCoordinates.length < 2) return Infinity;
            let bestDistance = Infinity;
            for (let index = 0; index < routeCoordinates.length - 1; index++) {
                const start = routeCoordinates[index];
                const end = routeCoordinates[index + 1];
                const distance = distancePointToSegmentMeters(pointLat, pointLng, start[0], start[1], end[0], end[1]);
                if (distance < bestDistance) bestDistance = distance;
            }
            return bestDistance;
        }

        function getRouteHighlightSet(pois) {
            const highlightSet = new Set();
            if (!tripRouteActive || tripRouteCoordinates.length < 2) return highlightSet;

            pois.forEach(poi => {
                const lat = Number(poi.lat);
                const lng = Number(poi.lng);
                if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
                const distance = distancePointToRouteMeters(lat, lng, tripRouteCoordinates);
                if (distance <= ROUTE_THRESHOLD_METERS) {
                    highlightSet.add(String(poi.fid));
                }
            });

            return highlightSet;
        }

        function haversineDistance(lat1, lng1, lat2, lng2) {
            const R = 6371000;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLng = (lng2 - lng1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLng / 2) * Math.sin(dLng / 2);
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        function setCheckpoint(lat, lng, radiusMeters) {
            clearCheckpointVisuals();
            checkpointLat = lat;
            checkpointLng = lng;
            checkpointRadius = radiusMeters;
            checkpointActive = true;

            checkpointMarker = L.circleMarker([lat, lng], {
                radius: 8, color: '#a85d00', fillColor: '#a85d00', fillOpacity: 0.9, weight: 3
            }).addTo(map);
            checkpointMarker.bindPopup('<b>Point de repère</b>');

            checkpointCircle = L.circle([lat, lng], {
                radius: radiusMeters, color: '#a85d00', fillColor: '#f0dcc0',
                fillOpacity: 0.15, weight: 2, dashArray: '8 6'
            }).addTo(map);

            map.setView([lat, lng], Math.max(10, map.getZoom()));
            currentPage = 1;
            render(currentPois);
        }

        function clearCheckpointVisuals() {
            if (checkpointMarker) { map.removeLayer(checkpointMarker); checkpointMarker = null; }
            if (checkpointCircle) { map.removeLayer(checkpointCircle); checkpointCircle = null; }
        }

        function clearCheckpoint() {
            clearCheckpointVisuals();
            checkpointActive = false;
            checkpointLat = null;
            checkpointLng = null;
            if (mapClickMode) toggleMapClickMode();
            document.getElementById('cp-city').value = '';
            document.getElementById('cp-radius').value = 500;
            document.getElementById('cp-unit').value = 'm';
            document.getElementById('cp-note').textContent = 'Choisis un lieu ou clique sur la carte.';
            currentPage = 1;
            render(currentPois);
        }

        function searchCheckpoint() {
            const cityInput = document.getElementById('cp-city');
            const city = findCityByInput(cityInput.value);
            if (!city) {
                document.getElementById('cp-note').textContent = 'Choisis une ville valide dans la liste.';
                return;
            }
            const radius = parseFloat(document.getElementById('cp-radius').value);
            const unit = document.getElementById('cp-unit').value;
            const radiusMeters = unit === 'km' ? radius * 1000 : radius;
            if (!radius || radius <= 0) {
                document.getElementById('cp-note').textContent = 'Indique un rayon valide.';
                return;
            }
            setCheckpoint(Number(city.lat), Number(city.lng), radiusMeters);
            document.getElementById('cp-note').textContent = `Point: ${city.nom}, rayon: ${radius} ${unit}`;
        }

        function toggleMapClickMode() {
            mapClickMode = !mapClickMode;
            const note = document.getElementById('cp-note');
            if (mapClickMode) {
                map.getContainer().style.cursor = 'crosshair';
                note.textContent = 'Clique sur la carte pour placer le point de repère.';
            } else {
                map.getContainer().style.cursor = '';
                note.textContent = checkpointActive
                    ? `Point actif, rayon: ${checkpointRadius}m`
                    : 'Choisis un lieu ou clique sur la carte.';
            }
        }

        function updatePagination(totalPages) {
            const info = document.getElementById('page-info');
            const prev = document.getElementById('prev-page');
            const next = document.getElementById('next-page');
            if (info) info.textContent = `Page ${currentPage} / ${totalPages}`;
            if (prev) prev.disabled = currentPage <= 1;
            if (next) next.disabled = currentPage >= totalPages;
        }

        function goToPage(page) {
            if (page < 1) return;
            currentPage = page;
            render(currentPois);
        }

        function render(pois) {
            currentPois = Array.isArray(pois) ? pois : [];
            const nextMarkers = L.layerGroup();
            const stats = document.getElementById('stats');

            let searchFiltered = currentPois;
            if (searchTerm) {
                const normalizedSearch = normalizeText(searchTerm);
                searchFiltered = currentPois.filter(poi =>
                    poi.name && normalizeText(poi.name).includes(normalizedSearch)
                );
            }

            let checkpointFiltered = searchFiltered;
            if (checkpointActive && checkpointLat !== null && checkpointLng !== null) {
                checkpointFiltered = searchFiltered.filter(poi => {
                    const lat = Number(poi.lat);
                    const lng = Number(poi.lng);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return false;
                    const d = haversineDistance(checkpointLat, checkpointLng, lat, lng);
                    poi.dist_cp = d;
                    return d <= checkpointRadius;
                });
            }

            const routeHighlights = getRouteHighlightSet(checkpointFiltered);
            const visiblePois = tripRouteActive
                ? checkpointFiltered.filter(poi => routeHighlights.has(String(poi.fid)))
                : checkpointFiltered;

            const counts = {};
            visiblePois.forEach(poi => { counts[poi.type] = (counts[poi.type] || 0) + 1; });
            const summary = [
                `Resto: ${counts['restaurant'] || 0}`,
                `Pharma: ${counts['pharmacy'] || 0}`,
                `Stations: ${counts['fuel'] || 0}`,
            ];

            const radiusLabel = checkpointRadius >= 1000
                ? `Rayon: ${(checkpointRadius / 1000).toFixed(1)} km`
                : `Rayon: ${checkpointRadius} m`;

            stats.innerHTML = `
                <span><span class="dot restaurant"></span> ${summary[0]}</span>
                <span><span class="dot pharmacy"></span> ${summary[1]}</span>
                <span><span class="dot fuel"></span> ${summary[2]}</span>
                <span style="font-weight:600">Total: ${visiblePois.length}</span>
                ${tripRouteActive ? `<span><span class="dot route"></span> Sur la route: ${routeHighlights.size}</span>` : ''}
                ${checkpointActive ? `<span><span class="dot" style="background:#a85d00"></span> ${radiusLabel}</span>` : ''}
            `;

            const distHeader = document.getElementById('dist-header');
            if (checkpointActive) {
                distHeader.textContent = 'Dist. CP';
            } else {
                distHeader.textContent = 'Dist.';
            }

            const tbody = document.getElementById('poi-list');
            const fragment = document.createDocumentFragment();
            const sortedPois = checkpointActive
                ? [...visiblePois].sort((a, b) => (a.dist_cp ?? Infinity) - (b.dist_cp ?? Infinity))
                : tripRouteActive
                    ? [...visiblePois].sort((a, b) => Number(a.distance_m || 0) - Number(b.distance_m || 0))
                    : visiblePois;

            const totalPages = Math.max(1, Math.ceil(sortedPois.length / PAGE_SIZE));
            if (currentPage > totalPages) currentPage = totalPages;
            const startIndex = (currentPage - 1) * PAGE_SIZE;
            const pagePois = sortedPois.slice(startIndex, startIndex + PAGE_SIZE);

            if (!pagePois.length) {
                tbody.replaceChildren();
                const emptyRow = document.createElement('tr');
                emptyRow.innerHTML = '<td colspan="5" class="empty-state">Aucun point trouvé avec les filtres actuels.</td>';
                fragment.appendChild(emptyRow);
                tbody.replaceChildren(fragment);

                if (markers) {
                    markers.remove();
                }
                markers = nextMarkers.addTo(map);
                updatePagination(totalPages);
                return;
            }

            pagePois.forEach(poi => {
                const isOnRoute = routeHighlights.has(String(poi.fid));
                const lat = Number(poi.lat);
                const lng = Number(poi.lng);

                const tr = document.createElement('tr');
                tr.className = isOnRoute ? 'on-route' : (tripRouteActive ? 'off-route' : '');
                tr.innerHTML = `
                    <td>${poi.name || '—'} ${isOnRoute ? '<span class="badge route">Route</span>' : ''}</td>
                    <td><span class="badge ${poi.type}"><span style="display:inline-block;width:0.65rem;text-align:center;margin-right:0.2rem">●</span>${labels[poi.type] || poi.type}</span></td>
                    <td>${poi.addr_city || '—'}</td>
                    <td>${poi.rn_ref ? '<span class="badge rn">' + poi.rn_ref + '</span>' : ''} ${poi.type_rn ? '<span class="badge muted">' + poi.type_rn + '</span>' : ''}</td>
                    <td>${checkpointActive ? ((poi.dist_cp ?? 0) >= 1000 ? ((poi.dist_cp / 1000).toFixed(2) + ' km') : (Math.round(poi.dist_cp ?? 0) + ' m')) : ((poi.distance_m ?? '—') + ' m')}</td>
                `;
                if (Number.isFinite(lat) && Number.isFinite(lng)) tr.onclick = () => map.setView([lat, lng], 15);
                fragment.appendChild(tr);
            });

            tbody.replaceChildren(fragment);

            if (markers) {
                markers.remove();
            }

            visiblePois.forEach(poi => {
                const isOnRoute = routeHighlights.has(String(poi.fid));
                const lat = Number(poi.lat);
                const lng = Number(poi.lng);
                if (Number.isFinite(lat) && Number.isFinite(lng) && (!tripRouteActive || isOnRoute)) {
                    const marker = createPoiMarker(lat, lng, poi.type, isOnRoute).addTo(nextMarkers);
                    const distLabel = checkpointActive
                        ? ((poi.dist_cp ?? 0) >= 1000 ? ((poi.dist_cp / 1000).toFixed(2) + ' km du point') : (Math.round(poi.dist_cp ?? 0) + ' m du point'))
                        : (poi.distance_m ? poi.distance_m + ' m' : '');
                    marker.bindPopup(`<b>${poi.name || '—'}</b><br>${labels[poi.type] || poi.type}${poi.addr_city ? '<br>' + poi.addr_city : ''}<br>RN: ${poi.rn_ref || '—'}${distLabel ? '<br>' + distLabel : ''}${isOnRoute ? '<br><b>Sur la route</b>' : ''}`);
                }
            });

            markers = nextMarkers.addTo(map);
            updatePagination(totalPages);
        }

        function filter(type, clickedEvent) {
            currentType = type;
            currentPage = 1;
            document.querySelectorAll('.filters button').forEach(button => button.classList.remove('active'));
            if (clickedEvent && clickedEvent.target) clickedEvent.target.classList.add('active');
            scheduleLoadPois(80);
        }

        function setRN(ref) {
            const valid = !ref || (window._rnRefs || []).some(r => r.ref === ref);
            if (valid && ref !== currentRN) {
                currentRN = ref || '';
                currentPage = 1;
                scheduleLoadPois(80);
                loadRoute(currentRN);
            }
        }

        function findCityByInput(value) {
            const normalized = normalizeText(value);
            if (!normalized) return null;
            return cityLookup.get(normalized) || null;
        }

        function clearTripRoute() {
            if (tripRoutingControl) {
                map.removeControl(tripRoutingControl);
                tripRoutingControl = null;
            }
            tripRouteCoordinates = [];
            tripRouteActive = false;
            currentPage = 1;
            setRouteMessage('Saisis deux villes pour tracer un trajet et surligner les restaurants, pharmacies et stations proches de la route.');
            scheduleLoadPois(0);
        }

        function buildTripRoute() {
            const startValue = document.getElementById('start-input').value;
            const endValue = document.getElementById('end-input').value;
            const startCity = findCityByInput(startValue);
            const endCity = findCityByInput(endValue);

            if (!startCity || !endCity) {
                setRouteMessage('Choisis deux villes présentes dans la liste de saisie automatique.');
                return;
            }

            if (tripRoutingControl) {
                map.removeControl(tripRoutingControl);
                tripRoutingControl = null;
            }

            tripRouteCoordinates = [];
            tripRouteActive = false;
            setRouteMessage('Calcul de l’itinéraire en cours...');

            tripRoutingControl = L.Routing.control({
                waypoints: [
                    L.latLng(Number(startCity.lat), Number(startCity.lng)),
                    L.latLng(Number(endCity.lat), Number(endCity.lng))
                ],
                routeWhileDragging: false,
                addWaypoints: false,
                draggableWaypoints: false,
                fitSelectedRoutes: true,
                showAlternatives: false,
                show: false,
                router: L.Routing.osrmv1({
                    serviceUrl: 'https://router.project-osrm.org/route/v1'
                }),
                lineOptions: {
                    styles: [{ color: '#d94848', opacity: 0.85, weight: 5 }]
                }
            });

            tripRoutingControl.on('routesfound', function (e) {
                const route = e.routes && e.routes[0];
                if (!route || !route.coordinates || !route.coordinates.length) {
                    tripRouteActive = false;
                    setRouteMessage('Itinéraire introuvable entre ces deux villes.');
                    loadPois();
                    return;
                }

                tripRouteCoordinates = route.coordinates.map(point => [point.lat, point.lng]);
                tripRouteActive = true;
                currentPage = 1;
                const summaryKm = route.summary ? Math.round(route.summary.totalDistance / 1000) : null;
                const summaryMin = route.summary ? Math.round(route.summary.totalTime / 60) : null;
                setRouteMessage(`${startCity.nom} → ${endCity.nom}${summaryKm !== null && summaryMin !== null ? ` : ${summaryKm} km, environ ${summaryMin} min.` : '.'}`);
                scheduleLoadPois(0);
            });

            tripRoutingControl.on('routingerror', function () {
                tripRouteCoordinates = [];
                tripRouteActive = false;
                setRouteMessage('Impossible de calculer cet itinéraire avec le service de routage.');
                scheduleLoadPois(0);
            });

            tripRoutingControl.addTo(map);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const inp = document.getElementById('rn-input');
            inp.addEventListener('input', () => {
                const v = inp.value;
                const exact = (window._rnRefs || []).some(r => r.ref === v);
                if (!v || exact) setRN(v);
            });
            inp.addEventListener('keydown', e => {
                if (e.key === 'Escape') { inp.value = ''; setRN(''); }
            });

            document.getElementById('search-input').addEventListener('input', () => {
                searchTerm = document.getElementById('search-input').value;
                currentPage = 1;
                render(currentPois);
            });

            document.getElementById('prev-page').addEventListener('click', () => goToPage(currentPage - 1));
            document.getElementById('next-page').addEventListener('click', () => goToPage(currentPage + 1));

            document.getElementById('cp-city').addEventListener('keydown', e => {
                if (e.key === 'Enter') searchCheckpoint();
            });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && mapClickMode) toggleMapClickMode();
            });
        });

        loadCities();
        loadRefs();
    </script>
</body>
</html>
