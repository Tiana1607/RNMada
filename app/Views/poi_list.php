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
        .header p { font-size: 0.9rem; opacity: 0.8; margin-top: 0.25rem; }
        .container { max-width: 1400px; margin: 0 auto; display: flex; gap: 1rem; padding: 1rem; }
        #map { flex: 1; height: calc(100vh - 120px); border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .sidebar { width: 480px; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; flex-direction: column; }
        .sidebar-header { padding: 1rem; border-bottom: 1px solid #eee; }
        .filters { display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; }
        .filters button { padding: 0.4rem 0.8rem; border: 1px solid #ddd; border-radius: 4px; background: white; cursor: pointer; font-size: 0.8rem; }
        .filters button.active { background: #1a3a5c; color: white; border-color: #1a3a5c; }
        .filters button:hover:not(.active) { background: #e8eef4; }
        .filters input { padding: 0.4rem; border: 1px solid #ddd; border-radius: 4px; font-size: 0.8rem; width: 160px; }
        .clear-btn { background: none; border: none; cursor: pointer; color: #999; font-size: 1rem; padding: 0.2rem; line-height: 1; }
        .clear-btn:hover { color: #333; }
        .leaflet-routing-container { display: none; } /* Cache le panneau OSRM */
        .stats { display: flex; gap: 1rem; padding: 0.75rem 1rem; border-bottom: 1px solid #eee; font-size: 0.85rem; }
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
    </style>
</head>
<body>
    <div class="header">
        <h1>POIs autour des Routes Nationales de Madagascar</h1>
        <p>Restaurants, pharmacies et stations-services situés à moins de 500 m des RN officielles</p>
    </div>

    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="filter-row">
                    <div class="filters">
                        <button onclick="filter('all')" class="active">Tous</button>
                        <button onclick="filter('restaurant')">Restaurants</button>
                        <button onclick="filter('pharmacy')">Pharmacies</button>
                        <button onclick="filter('fuel')">Stations</button>
                    </div>
                    <!-- Autocomplete pour filtrer par RN -->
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
        // Carte Leaflet avec fond OSM
        const map = L.map('map').setView([-18.9, 47.5], 6);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> contributors'
        }).addTo(map);

        let markers = L.layerGroup().addTo(map);  // POIs
        let currentType = 'all';
        let currentRN = '';
        const colors = { restaurant: '#e74c3c', pharmacy: '#2ecc71', fuel: '#f39c12' };
        const labels = { restaurant: 'Restaurant', pharmacy: 'Pharmacie', fuel: 'Station' };

        let routingControl = null;  // Contrôle OSRM

        // Charge l'itinéraire OSRM entre les villes de la RN
        function loadRoute(rn) {
            if (routingControl) { map.removeControl(routingControl); routingControl = null; }
            if (!rn) return;
            fetch('/pois/route?rn=' + encodeURIComponent(rn))
                .then(r => r.json())
                .then(data => {
                    if (!data || !data.waypoints || data.waypoints.length < 2) return;
                    const waypoints = data.waypoints.map(w => L.latLng(w.lat, w.lng));
                    routingControl = L.Routing.control({
                        waypoints: waypoints,
                        routeWhileDragging: true,
                        router: L.Routing.osrmv1({
                            serviceUrl: 'https://router.project-osrm.org/route/v1'
                        }),
                        lineOptions: { styles: [{ color: '#ff0000', opacity: 0.7, weight: 5 }] },
                        show: false,        // Cache les instructions
                        addWaypoints: false,
                        fitSelectedRoutes: true,
                        showAlternatives: false
                    }).addTo(map);
                });
        }

        // Charge la liste des RN dans le datalist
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
                    loadPois();
                });
        }

        // Charge les POIs depuis l'API
        function loadPois() {
            let url = '/pois/json?';
            if (currentType !== 'all') url += 'type=' + currentType + '&';
            if (currentRN) url += 'rn=' + currentRN;
            fetch(url).then(r => r.json()).then(render);
        }

        // Affiche les POIs sur la carte + tableau
        function render(pois) {
            markers.clearLayers();
            document.getElementById('poi-list').innerHTML = '';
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
            pois.forEach(p => {
                if (p.lat && p.lng) {
                    const m = L.circleMarker([p.lat, p.lng], {
                        radius: 6, fillColor: colors[p.type] || '#999',
                        color: '#fff', weight: 2, opacity: 1, fillOpacity: 0.8
                    }).addTo(markers);
                    m.bindPopup(`<b>${p.name || '—'}</b><br>${labels[p.type]||p.type}${p.addr_city ? '<br>' + p.addr_city : ''}<br>RN: ${p.rn_ref || '—'}`);
                }
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${p.name || '—'}</td>
                    <td><span class="badge ${p.type}">${labels[p.type]||p.type}</span></td>
                    <td>${p.addr_city || '—'}</td>
                    <td>${p.rn_ref ? '<span class="badge rn">' + p.rn_ref + '</span>' : ''} ${p.type_rn ? '<span class="badge ' + p.type_rn + '">' + p.type_rn + '</span>' : ''}</td>
                    <td>${p.distance_m}m</td>
                `;
                if (p.lat && p.lng) tr.onclick = () => map.setView([p.lat, p.lng], 15);
                tbody.appendChild(tr);
            });
        }

        // Filtre par type de POI
        function filter(type) {
            currentType = type;
            document.querySelectorAll('.filters button').forEach(b => b.classList.remove('active'));
            event.target.classList.add('active');
            loadPois();
        }

        // Filtre par RN (déclenche le routage OSRM)
        function setRN(ref) {
            const valid = !ref || (window._rnRefs || []).some(r => r.ref === ref);
            if (valid && ref !== currentRN) { currentRN = ref || ''; loadPois(); loadRoute(currentRN); }
        }

        // Autocomplete : déclenche setRN dès qu'une RN exacte est tapée/sélectionnée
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

        loadRefs();
    </script>
</body>
</html>
