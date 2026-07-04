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
                    <input id="rn-input" type="text" list="rn-datalist" placeholder="Tapez une RN..." autocomplete="off">
                    <datalist id="rn-datalist">
                        <option value="">Toutes les RN</option>
                    </datalist>
                    <button class="clear-btn" onclick="document.getElementById('rn-input').value='';setRN('');document.getElementById('rn-input').focus()" title="Effacer">✕</button>
                </div>
            </div>
            <div class="stats" id="stats"></div>
            <div class="list">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Type</th>
                            <th>Ville</th>
                            <th>RN</th>
                            <th>Dist.</th>
                        </tr>
                    </thead>
                    <tbody id="poi-list"></tbody>
                </table>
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

        function render(pois) {
            currentPois = Array.isArray(pois) ? pois : [];
            const nextMarkers = L.layerGroup();
            const stats = document.getElementById('stats');
            const routeHighlights = getRouteHighlightSet(currentPois);
            const visiblePois = tripRouteActive
                ? currentPois.filter(poi => routeHighlights.has(String(poi.fid)))
                : currentPois;

            const counts = {};
            visiblePois.forEach(poi => { counts[poi.type] = (counts[poi.type] || 0) + 1; });
            const summary = [
                `Resto: ${counts['restaurant'] || 0}`,
                `Pharma: ${counts['pharmacy'] || 0}`,
                `Stations: ${counts['fuel'] || 0}`,
            ];

            stats.innerHTML = `
                <span><span class="dot restaurant"></span> ${summary[0]}</span>
                <span><span class="dot pharmacy"></span> ${summary[1]}</span>
                <span><span class="dot fuel"></span> ${summary[2]}</span>
                <span style="font-weight:600">Total: ${visiblePois.length}</span>
                ${tripRouteActive ? `<span><span class="dot route"></span> Sur la route: ${routeHighlights.size}</span>` : ''}
            `;

            const tbody = document.getElementById('poi-list');
            const fragment = document.createDocumentFragment();
            const rows = tripRouteActive
                ? [...visiblePois].sort((a, b) => Number(a.distance_m || 0) - Number(b.distance_m || 0))
                : visiblePois;

            if (!rows.length) {
                tbody.replaceChildren();
                const emptyRow = document.createElement('tr');
                emptyRow.innerHTML = '<td colspan="5" class="empty-state">Aucun point trouvé avec les filtres actuels.</td>';
                fragment.appendChild(emptyRow);
                tbody.replaceChildren(fragment);

                if (markers) {
                    markers.remove();
                }
                markers = nextMarkers.addTo(map);
                return;
            }

            rows.forEach(poi => {
                const isOnRoute = routeHighlights.has(String(poi.fid));
                const lat = Number(poi.lat);
                const lng = Number(poi.lng);

                if (Number.isFinite(lat) && Number.isFinite(lng) && (!tripRouteActive || isOnRoute)) {
                    const marker = createPoiMarker(lat, lng, poi.type, isOnRoute).addTo(nextMarkers);
                    marker.bindPopup(`<b>${poi.name || '—'}</b><br>${labels[poi.type] || poi.type}${poi.addr_city ? '<br>' + poi.addr_city : ''}<br>RN: ${poi.rn_ref || '—'}${isOnRoute ? '<br><b>Sur la route</b>' : ''}`);
                }

                const tr = document.createElement('tr');
                tr.className = isOnRoute ? 'on-route' : (tripRouteActive ? 'off-route' : '');
                tr.innerHTML = `
                    <td>${poi.name || '—'} ${isOnRoute ? '<span class="badge route">Route</span>' : ''}</td>
                    <td><span class="badge ${poi.type}"><span style="display:inline-block;width:0.65rem;text-align:center;margin-right:0.2rem">●</span>${labels[poi.type] || poi.type}</span></td>
                    <td>${poi.addr_city || '—'}</td>
                    <td>${poi.rn_ref ? '<span class="badge rn">' + poi.rn_ref + '</span>' : ''} ${poi.type_rn ? '<span class="badge muted">' + poi.type_rn + '</span>' : ''}</td>
                    <td>${poi.distance_m ?? '—'} m</td>
                `;
                if (Number.isFinite(lat) && Number.isFinite(lng)) tr.onclick = () => map.setView([lat, lng], 15);
                fragment.appendChild(tr);
            });

            tbody.replaceChildren(fragment);

            if (markers) {
                markers.remove();
            }
            markers = nextMarkers.addTo(map);
        }

        function filter(type, clickedEvent) {
            currentType = type;
            document.querySelectorAll('.filters button').forEach(button => button.classList.remove('active'));
            if (clickedEvent && clickedEvent.target) clickedEvent.target.classList.add('active');
            scheduleLoadPois(80);
        }

        function setRN(ref) {
            const valid = !ref || (window._rnRefs || []).some(r => r.ref === ref);
            if (valid && ref !== currentRN) {
                currentRN = ref || '';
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
        });

        loadCities();
        loadRefs();
    </script>
</body>
</html>
