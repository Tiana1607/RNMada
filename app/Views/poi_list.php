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
        .header { background: #1a3a5c; color: white; padding: 1.5rem 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: .5rem; }
        .header h1 { font-size: 1.5rem; font-weight: 600; }
        .header p { font-size: 0.9rem; opacity: 0.8; margin-top: 0.25rem; }
        .header .rn-list-btn { background: #ffffff22; border: 1px solid #ffffff55; color: #fff; padding: .5rem 1rem; border-radius: 6px; cursor: pointer; font-size: .85rem; }
        .header .rn-list-btn:hover { background: #ffffff3a; }
        .container { max-width: 1400px; margin: 0 auto; display: flex; gap: 1rem; padding: 1rem; }
        #map { flex: 1; height: calc(100vh - 120px); border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .sidebar { width: 500px; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; flex-direction: column; }
        .sidebar-header { padding: 1rem; border-bottom: 1px solid #eee; display: flex; flex-direction: column; gap: .6rem; }
        .filters { display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; }
        .filters button { padding: 0.4rem 0.8rem; border: 1px solid #ddd; border-radius: 4px; background: white; cursor: pointer; font-size: 0.8rem; }
        .filters button.active { background: #1a3a5c; color: white; border-color: #1a3a5c; }
        .filters button:hover:not(.active) { background: #e8eef4; }
        .filters input, .filters select { padding: 0.4rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.8rem; }
        .filters input { width: 160px; }
        .clear-btn { background: none; border: none; cursor: pointer; color: #999; font-size: 1rem; padding: 0.2rem; line-height: 1; }
        .clear-btn:hover { color: #333; }
        .leaflet-routing-container { display: none; } /* Cache le panneau OSRM par défaut */
        .stats { display: flex; gap: 1rem; padding: 0.75rem 1rem; border-bottom: 1px solid #eee; font-size: 0.85rem; flex-wrap: wrap; }
        .stats span { display: flex; align-items: center; gap: 0.3rem; }
        .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
        .dot.restaurant { background: #e74c3c; }
        .dot.pharmacy { background: #2ecc71; }
        .dot.fuel { background: #f39c12; }
        .list { flex: 1; overflow-y: auto; }
        .list table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
        .list th { position: sticky; top: 0; background: #f8f9fa; text-align: left; padding: 0.4rem; border-bottom: 2px solid #dee2e6; font-size: 0.75rem; }
        .list td { padding: 0.3rem 0.4rem; border-bottom: 1px solid #eee; cursor: pointer; }
        .list tr:hover { background: #f0f4f8; }
        .badge { display: inline-block; padding: 0.15rem 0.4rem; border-radius: 3px; font-size: 0.65rem; font-weight: 600; text-transform: uppercase; }
        .badge.primary { background: #cce5ff; color: #004085; }
        .badge.secondary { background: #d4edda; color: #155724; }
        .badge.tertiary { background: #fff3cd; color: #856404; }
        .badge.restaurant { background: #fce4e4; color: #c0392b; }
        .badge.pharmacy { background: #d5f5e3; color: #1e8449; }
        .badge.fuel { background: #fef5e7; color: #b7950b; }
        .badge.rn { background: #e8daef; color: #6c3483; }
        .subtitle { font-size: 0.75rem; color: #888; margin-top: 0.3rem; }
        .filter-row { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }
        .section-title { font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; color: #888; font-weight: 700; margin-bottom: .2rem; }
        .itinerary-row { display: flex; gap: .4rem; align-items: center; flex-wrap: wrap; }
        .itinerary-row select, .itinerary-row input { padding: .4rem; border: 1px solid #ddd; border-radius: 4px; font-size: .8rem; }
        .itinerary-row button { padding: .4rem .8rem; border: none; border-radius: 4px; background: #1a3a5c; color: #fff; cursor: pointer; font-size: .8rem; }
        .itinerary-row button:hover { background: #14304c; }
        .itinerary-row button.secondary { background: #eee; color: #333; }
        .itinerary-row button.secondary:hover { background: #ddd; }
        .route-summary { display: none; background: #eaf3ff; border: 1px solid #cfe3fb; border-radius: 6px; padding: .6rem .8rem; font-size: .85rem; }
        .route-summary.active { display: flex; gap: 1.2rem; flex-wrap: wrap; }
        .route-summary b { color: #1a3a5c; }

        /* Modal liste des RN */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1000; align-items: center; justify-content: center; }
        .modal-overlay.open { display: flex; }
        .modal-box { background: #fff; border-radius: 8px; width: min(700px, 92vw); max-height: 82vh; display: flex; flex-direction: column; box-shadow: 0 10px 40px rgba(0,0,0,.25); }
        .modal-box header { padding: 1rem; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .modal-box header h2 { font-size: 1.1rem; }
        .modal-box header button { border: none; background: none; font-size: 1.2rem; cursor: pointer; color: #888; }
        .modal-box .modal-body { overflow-y: auto; padding: 0 1rem 1rem; }
        .modal-box table { width: 100%; border-collapse: collapse; font-size: .82rem; }
        .modal-box th { position: sticky; top: 0; background: #f8f9fa; text-align: left; padding: .5rem; border-bottom: 2px solid #dee2e6; }
        .modal-box td { padding: .45rem .5rem; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>POIs autour des Routes Nationales de Madagascar</h1>
            <p>Restaurants, pharmacies et stations-services situés le long des RN officielles</p>
        </div>
        <button class="rn-list-btn" onclick="openRnModal()">Liste des Routes Nationales</button>
    </div>

    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header">

                <!-- Affichage par catégorie (Kenny) -->
                <div class="filter-row">
                    <div class="filters">
                        <button onclick="filter('all')" class="active">Tous</button>
                        <button onclick="filter('restaurant')">Restaurants</button>
                        <button onclick="filter('pharmacy')">Pharmacies</button>
                        <button onclick="filter('fuel')">Stations</button>
                    </div>
                </div>

                <!-- Filtre rapide par RN existante -->
                <div class="filter-row">
                    <input id="rn-input" type="text" list="rn-datalist" placeholder="Filtrer par RN (ex: RN7)..." autocomplete="off">
                    <datalist id="rn-datalist">
                        <option value="">Toutes les RN</option>
                    </datalist>
                    <button class="clear-btn" onclick="document.getElementById('rn-input').value='';setRN('');document.getElementById('rn-input').focus()" title="Effacer">✕</button>

                    <!-- Filtre par rayon (Jeremie) -->
                    <select id="radius-select" onchange="onRadiusChange()">
                        <option value="">Rayon: tous</option>
                        <option value="200">≤ 200 m</option>
                        <option value="500" selected>≤ 500 m</option>
                        <option value="1000">≤ 1 km</option>
                        <option value="2000">≤ 2 km</option>
                        <option value="5000">≤ 5 km</option>
                    </select>
                </div>

                <!-- Définition d'itinéraire libre (Aina) : ex Tana - Antsirabe -->
                <div>
                    <div class="section-title">Définir un itinéraire</div>
                    <div class="itinerary-row">
                        <input id="origin-input" type="text" list="villes-datalist" placeholder="Ville de départ (ex: Antananarivo)">
                        <input id="dest-input" type="text" list="villes-datalist" placeholder="Ville d'arrivée (ex: Antsirabe)">
                        <datalist id="villes-datalist"></datalist>
                        <button onclick="calculateItinerary()">Calculer</button>
                        <button class="secondary" onclick="clearItinerary()">Effacer</button>
                    </div>
                    <!-- Estimation du trajet (Rovatiana) -->
                    <div id="route-summary" class="route-summary">
                        <span>📏 Distance: <b id="route-distance">—</b></span>
                        <span>⏱️ Durée estimée: <b id="route-duration">—</b></span>
                    </div>
                </div>
            </div>

            <div class="stats" id="stats"></div>
            <div class="subtitle" id="list-subtitle" style="padding: 0 1rem;"></div>
            <div class="list">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Type</th>
                            <th>Ville</th>
                            <th>RN / Dist.</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="poi-list"></tbody>
                </table>
            </div>
        </div>
        <div id="map"></div>
    </div>

    <!-- Modal : liste complète des RN (Mandresy) -->
    <div class="modal-overlay" id="rn-modal">
        <div class="modal-box">
            <header>
                <h2>Liste des Routes Nationales officielles</h2>
                <button onclick="closeRnModal()">✕</button>
            </header>
            <div class="modal-body">
                <table>
                    <thead>
                        <tr><th>Réf.</th><th>Villes principales</th><th>Longueur</th><th>Groupe</th></tr>
                    </thead>
                    <tbody id="rn-full-list"></tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Carte Leaflet avec fond OSM
        const map = L.map('map').setView([-18.9, 47.5], 6);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> contributors'
        }).addTo(map);

        let markers = L.layerGroup().addTo(map);      // POIs (filtre catégorie / RN / rayon)
        let routeMarkers = L.layerGroup().addTo(map); // POIs trouvés le long de l'itinéraire libre
        let currentType = 'all';
        let currentRN = '';
        let currentRadius = document.getElementById('radius-select').value; // rayon en mètres ('' = illimité)
        const colors = { restaurant: '#e74c3c', pharmacy: '#2ecc71', fuel: '#f39c12' };
        const labels = { restaurant: 'Restaurant', pharmacy: 'Pharmacie', fuel: 'Station' };

        let routingControl = null;   // Contrôle OSRM (RN existante OU itinéraire libre)
        let itineraryActive = false; // true quand un itinéraire libre est calculé

        // ============================================================
        // Chargement des villes (pour l'itinéraire libre origine/destination)
        // ============================================================
        function loadVilles() {
            fetch('/pois/villes')
                .then(r => r.json())
                .then(villes => {
                    window._villes = villes;
                    const dl = document.getElementById('villes-datalist');
                    dl.innerHTML = '';
                    villes.forEach(v => {
                        const opt = document.createElement('option');
                        opt.value = v.nom;
                        dl.appendChild(opt);
                    });
                });
        }

        // ============================================================
        // Chargement de la liste des RN (datalist filtre rapide + modal complet)
        // ============================================================
        function loadRefs() {
            fetch('/pois/refs')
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

                    // Remplit le tableau complet des RN (Mandresy)
                    const tbody = document.getElementById('rn-full-list');
                    tbody.innerHTML = '';
                    refs.forEach(r => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td><span class="badge rn">${r.ref}</span></td>
                            <td>${r.villes_principales}</td>
                            <td>${r.longueur_km ? r.longueur_km + ' km' : '—'}</td>
                            <td>${r.groupe || '—'}</td>
                        `;
                        tbody.appendChild(tr);
                    });

                    loadPois();
                });
        }

        function openRnModal() { document.getElementById('rn-modal').classList.add('open'); }
        function closeRnModal() { document.getElementById('rn-modal').classList.remove('open'); }

        // ============================================================
        // Affichage de la liste des POIs (catégorie / RN / rayon)
        // ============================================================
        function loadPois() {
            let url = '/pois/json?';
            if (currentType !== 'all') url += 'type=' + currentType + '&';
            if (currentRN) url += 'rn=' + encodeURIComponent(currentRN) + '&';
            if (currentRadius) url += 'radius=' + encodeURIComponent(currentRadius);
            fetch(url).then(r => r.json()).then(pois => render(pois, 'rn'));
        }

        // Affiche les POIs sur la carte + tableau
        // source: 'rn' (liste normale) ou 'route' (itinéraire libre)
        function render(pois, source) {
            const layer = source === 'route' ? routeMarkers : markers;
            layer.clearLayers();
            if (source !== 'route') document.getElementById('poi-list').innerHTML = '';

            const subtitle = document.getElementById('list-subtitle');
            subtitle.textContent = source === 'route'
                ? 'Restaurants, pharmacies et stations le long de l\'itinéraire calculé'
                : 'Restaurants, pharmacies et stations autour des RN officielles';

            const stats = document.getElementById('stats');
            const counts = {};
            pois.forEach(p => { counts[p.type] = (counts[p.type] || 0) + 1; });
            stats.innerHTML = `
                <span><span class="dot restaurant"></span> Resto: ${counts['restaurant']||0}</span>
                <span><span class="dot pharmacy"></span> Pharma: ${counts['pharmacy']||0}</span>
                <span><span class="dot fuel"></span> Stations: ${counts['fuel']||0}</span>
                <span style="font-weight:600">Total: ${pois.length}</span>
            `;

            const tbody = document.getElementById('poi-list');
            if (source === 'route') tbody.innerHTML = ''; // l'itinéraire remplace la liste normale pendant qu'il est actif

            pois.forEach(p => {
                if (p.lat && p.lng) {
                    const m = L.circleMarker([p.lat, p.lng], {
                        radius: 6, fillColor: colors[p.type] || '#999',
                        color: source === 'route' ? '#1a3a5c' : '#fff', weight: 2, opacity: 1, fillOpacity: 0.8
                    }).addTo(layer);
                    m.bindPopup(`<b>${p.name || '—'}</b><br>${labels[p.type]||p.type}${p.addr_city ? '<br>' + p.addr_city : ''}${p.rn_ref ? '<br>RN: ' + p.rn_ref : ''}${p.distance_m ? '<br>' + Math.round(p.distance_m) + ' m' : ''}`);
                }
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${p.name || '—'}</td>
                    <td><span class="badge ${p.type}">${labels[p.type]||p.type}</span></td>
                    <td>${p.addr_city || '—'}</td>
                    <td>${p.rn_ref ? '<span class="badge rn">' + p.rn_ref + '</span>' : (p.distance_m ? Math.round(p.distance_m) + ' m' : '—')}</td>
                    <td></td>
                `;
                if (p.lat && p.lng) tr.onclick = () => map.setView([p.lat, p.lng], 15);
                tbody.appendChild(tr);
            });
        }

        // Filtre par type de POI (Kenny)
        function filter(type) {
            currentType = type;
            document.querySelectorAll('.filters button').forEach(b => b.classList.remove('active'));
            event.target.classList.add('active');
            if (itineraryActive) {
                findPoisNearRoute(); // ré-applique le filtre catégorie sur l'itinéraire en cours
            } else {
                loadPois();
            }
        }

        // Filtre par RN existante (déclenche le routage OSRM basé sur les villes de la RN)
        function setRN(ref) {
            const valid = !ref || (window._rnRefs || []).some(r => r.ref === ref);
            if (valid && ref !== currentRN) {
                currentRN = ref || '';
                clearItinerary(false); // une RN et un itinéraire libre ne coexistent pas
                loadPois();
                loadRnRoute(currentRN);
            }
        }

        // Charge l'itinéraire OSRM entre les villes officielles d'une RN
        function loadRnRoute(rn) {
            resetRoutingControl();
            if (!rn) return;
            fetch('/pois/route?rn=' + encodeURIComponent(rn))
                .then(r => r.json())
                .then(data => {
                    if (!data || !data.waypoints || data.waypoints.length < 2) return;
                    const waypoints = data.waypoints.map(w => L.latLng(w.lat, w.lng));
                    buildRoutingControl(waypoints, false);
                });
        }

        // ============================================================
        // Filtre par rayon (Jeremie)
        // ============================================================
        function onRadiusChange() {
            currentRadius = document.getElementById('radius-select').value;
            if (itineraryActive) {
                findPoisNearRoute();
            } else {
                loadPois();
            }
        }

        // ============================================================
        // Définition d'itinéraire libre : ex Tana - Antsirabe (Aina)
        // ============================================================
        function findVilleCoords(nom) {
            if (!nom) return null;
            const v = (window._villes || []).find(v => v.nom.toLowerCase() === nom.trim().toLowerCase());
            return v ? L.latLng(parseFloat(v.lat), parseFloat(v.lng)) : null;
        }

        function calculateItinerary() {
            const originName = document.getElementById('origin-input').value;
            const destName = document.getElementById('dest-input').value;
            const origin = findVilleCoords(originName);
            const dest = findVilleCoords(destName);

            if (!origin || !dest) {
                alert('Choisissez une ville de départ et d\'arrivée valides (liste proposée par le champ).');
                return;
            }

            currentRN = '';
            document.getElementById('rn-input').value = '';
            resetRoutingControl();
            itineraryActive = true;
            buildRoutingControl([origin, dest], true);
        }

        function clearItinerary(hideSummary = true) {
            itineraryActive = false;
            routeMarkers.clearLayers();
            resetRoutingControl();
            if (hideSummary) {
                document.getElementById('route-summary').classList.remove('active');
                document.getElementById('origin-input').value = '';
                document.getElementById('dest-input').value = '';
                loadPois();
            }
        }

        function resetRoutingControl() {
            if (routingControl) { map.removeControl(routingControl); routingControl = null; }
        }

        // Construit le contrôle de routage OSRM (utilisé pour RN existante ET itinéraire libre)
        function buildRoutingControl(waypoints, isFreeItinerary) {
            routingControl = L.Routing.control({
                waypoints: waypoints,
                routeWhileDragging: false,
                router: L.Routing.osrmv1({ serviceUrl: 'https://router.project-osrm.org/route/v1' }),
                lineOptions: { styles: [{ color: '#ff0000', opacity: 0.7, weight: 5 }] },
                show: false,
                addWaypoints: false,
                fitSelectedRoutes: true,
                showAlternatives: false
            }).addTo(map);

            if (isFreeItinerary) {
                routingControl.on('routesfound', function (e) {
                    const route = e.routes[0];
                    showRouteEstimation(route.summary); // Estimation du trajet (Rovatiana)

                    // Coordonnées détaillées du tracé -> recherche des POIs à proximité
                    const coords = route.coordinates.map(c => [c.lat, c.lng]);
                    findPoisNearRoute(coords);
                });
                routingControl.on('routingerror', function () {
                    alert("Impossible de calculer l'itinéraire (service de routage indisponible).");
                });
            }
        }

        // Estimation du trajet : distance + durée (Rovatiana)
        function showRouteEstimation(summary) {
            const km = (summary.totalDistance / 1000).toFixed(1);
            const totalMinutes = Math.round(summary.totalTime / 60);
            const h = Math.floor(totalMinutes / 60);
            const m = totalMinutes % 60;
            const duree = h > 0 ? `${h} h ${m} min` : `${m} min`;

            document.getElementById('route-distance').textContent = km + ' km';
            document.getElementById('route-duration').textContent = duree;
            document.getElementById('route-summary').classList.add('active');
        }

        // Recherche des restaurants / pharmacies / stations le long de l'itinéraire calculé,
        // avec application du filtre catégorie + filtre par rayon (Jeremie)
        let lastRouteCoords = null;
        function findPoisNearRoute(coords) {
            if (coords) lastRouteCoords = coords;
            if (!lastRouteCoords) return;

            fetch('/pois/near-route', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    coords: lastRouteCoords,
                    radius: currentRadius ? parseInt(currentRadius, 10) : 500,
                    type: currentType !== 'all' ? currentType : null
                })
            })
                .then(r => r.json())
                .then(pois => {
                    if (pois.error) { console.error(pois.error); return; }
                    render(pois, 'route');
                });
        }

        loadVilles();
        loadRefs();
    </script>
</body>
</html>