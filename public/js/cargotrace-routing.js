/**
 * CargoTrace Multimodal Route Geometry Engine
 * - SEA: Shortest-path over real maritime sea lanes (Malacca, Suez, Red Sea, Pacific, etc.)
 * - AIR: Smooth Great Circle flight arcs
 * - LAND: Direct overland corridor
 * - Automatically splits segments crossing the ±180° antimeridian so lines never cut across the world map.
 */
window.CargoTraceRouting = (function () {
    const SEA_NODES = {
        java_sea:        [-5.6, 107.4],
        sunda:           [-6.1, 105.7],
        south_java:      [-8.8, 112.0],
        lombok_south:    [-9.5, 116.5],
        karimata:        [-1.8, 108.6],
        malacca_s:       [1.2, 103.6],
        malacca_n:       [5.6, 98.4],
        andaman:         [8.5, 92.8],
        sri_lanka:       [5.2, 80.4],
        arabian_e:       [10.5, 68.5],
        arabian_w:       [13.5, 53.0],
        oman_sea:        [21.5, 60.5],
        ras_al_hadd:     [22.6, 60.2],
        muscat_offshore: [24.5, 58.5],
        hormuz:          [26.2, 56.5],
        aden:            [12.2, 45.0],
        bab_el_mandeb:   [12.7, 43.3],
        red_sea_c:       [20.2, 38.6],
        suez:            [29.9, 32.55],
        port_said:       [31.5, 32.3],
        med_e:           [33.4, 29.0],
        med_c:           [35.8, 17.5],
        med_w:           [37.4, 4.5],
        gibraltar:       [35.95, -5.5],
        cape_st_vincent: [36.8, -9.2],
        iberia_w:        [38.5, -10.5],
        biscay:          [46.0, -7.5],
        english_channel: [49.8, -3.5],
        dover:           [51.1, 1.5],
        north_sea:       [52.4, 3.6],
        north_sea_east:  [54.2, 7.6],
        scs_s:           [4.2, 107.5],
        scs_c:           [13.8, 113.8],
        luzon:           [20.6, 120.6],
        ecs:             [28.5, 124.5],
        korea_strait:    [34.0, 129.0],
        japan_pac:       [34.6, 141.0],
        pacific_w:       [32.5, 166.0],
        pacific_e:       [32.5, -146.0],
        cal_coast:       [33.5, -119.0],
        timor_sea:       [-11.5, 125.0],
        arafura:         [-9.5, 134.0],
        torres:          [-10.5, 142.3],
        coral_sea:       [-16.5, 150.0],
        tasman_sea:      [-33.6, 152.5],
        cape_hope:       [-35.0, 20.0],
        atlantic_s:      [-10.0, -15.0],
        atlantic_nw:     [35.0, -65.0]
    };

    const SEA_EDGES = [
        ['java_sea', 'sunda'], ['java_sea', 'karimata'],
        ['sunda', 'malacca_n'], ['sunda', 'sri_lanka'], ['sunda', 'south_java'],
        ['south_java', 'lombok_south'], ['lombok_south', 'timor_sea'],
        ['karimata', 'malacca_s'], ['karimata', 'scs_s'],
        ['malacca_s', 'malacca_n'], ['malacca_s', 'scs_s'],
        ['malacca_n', 'andaman'], ['andaman', 'sri_lanka'],
        ['sri_lanka', 'arabian_e'], ['sri_lanka', 'south_java'],
        ['arabian_e', 'arabian_w'], ['arabian_e', 'oman_sea'],
        ['oman_sea', 'ras_al_hadd'], ['ras_al_hadd', 'muscat_offshore'], ['muscat_offshore', 'hormuz'], ['oman_sea', 'arabian_w'],
        ['arabian_w', 'aden'], ['arabian_w', 'cape_hope'],
        ['aden', 'bab_el_mandeb'], ['bab_el_mandeb', 'red_sea_c'], ['red_sea_c', 'suez'],
        ['suez', 'port_said'], ['port_said', 'med_e'],
        ['med_e', 'med_c'], ['med_c', 'med_w'], ['med_w', 'gibraltar'],
        ['gibraltar', 'cape_st_vincent'], ['cape_st_vincent', 'iberia_w'], ['iberia_w', 'biscay'], ['biscay', 'english_channel'],
        ['english_channel', 'dover'], ['dover', 'north_sea'], ['north_sea', 'north_sea_east'],
        ['iberia_w', 'atlantic_nw'], ['gibraltar', 'atlantic_s'], ['atlantic_s', 'cape_hope'],
        ['scs_s', 'scs_c'], ['scs_c', 'luzon'], ['luzon', 'ecs'], ['luzon', 'japan_pac'],
        ['ecs', 'korea_strait'], ['ecs', 'japan_pac'], ['korea_strait', 'japan_pac'],
        ['japan_pac', 'pacific_w'], ['pacific_w', 'pacific_e'], ['pacific_e', 'cal_coast'],
        ['timor_sea', 'arafura'], ['arafura', 'torres'], ['torres', 'coral_sea'], ['coral_sea', 'tasman_sea'],
        ['timor_sea', 'scs_c'], ['coral_sea', 'pacific_w']
    ];

    function haversine(a, b) {
        const toRad = d => d * Math.PI / 180;
        const dLat = toRad(b[0] - a[0]);
        let dLng = b[1] - a[1];
        if (dLng > 180) dLng -= 360;
        if (dLng < -180) dLng += 360;
        dLng = toRad(dLng);
        const lat1 = toRad(a[0]);
        const lat2 = toRad(b[0]);
        const h = Math.sin(dLat / 2) ** 2 + Math.cos(lat1) * Math.cos(lat2) * Math.sin(dLng / 2) ** 2;
        return 2 * Math.asin(Math.min(1, Math.sqrt(h)));
    }

    // Build adjacency list
    const adj = {};
    Object.keys(SEA_NODES).forEach(k => { adj[k] = []; });
    SEA_EDGES.forEach(([u, v]) => {
        const w = haversine(SEA_NODES[u], SEA_NODES[v]);
        adj[u].push({ to: v, w });
        adj[v].push({ to: u, w });
    });

    function nearestSeaNode(coord) {
        let best = null;
        let bestDist = Infinity;
        for (const [k, pos] of Object.entries(SEA_NODES)) {
            const d = haversine(coord, pos);
            if (d < bestDist) {
                bestDist = d;
                best = k;
            }
        }
        return best;
    }

    function shortestSeaPath(startCoord, endCoord) {
        if (haversine(startCoord, endCoord) < 0.08) {
            return [startCoord, endCoord];
        }
        const startKey = nearestSeaNode(startCoord);
        const endKey = nearestSeaNode(endCoord);

        const dist = {};
        const prev = {};
        const unvisited = new Set(Object.keys(SEA_NODES));
        unvisited.forEach(k => { dist[k] = Infinity; });
        dist[startKey] = 0;

        while (unvisited.size > 0) {
            let u = null;
            for (const k of unvisited) {
                if (u === null || dist[k] < dist[u]) u = k;
            }
            if (u === null || dist[u] === Infinity || u === endKey) break;
            unvisited.delete(u);

            for (const edge of adj[u]) {
                if (!unvisited.has(edge.to)) continue;
                const alt = dist[u] + edge.w;
                if (alt < dist[edge.to]) {
                    dist[edge.to] = alt;
                    prev[edge.to] = u;
                }
            }
        }

        const pathKeys = [];
        let curr = endKey;
        while (curr) {
            pathKeys.unshift(curr);
            curr = prev[curr];
        }

        const coords = [startCoord];
        pathKeys.forEach(k => coords.push(SEA_NODES[k]));
        coords.push(endCoord);
        return coords;
    }

    function greatCirclePoints(a, b, steps = 18) {
        const toRad = d => d * Math.PI / 180;
        const toDeg = r => r * 180 / Math.PI;
        const lat1 = toRad(a[0]), lon1 = toRad(a[1]);
        const lat2 = toRad(b[0]), lon2 = toRad(b[1]);

        const d = haversine(a, b);
        if (d < 0.01) return [a, b];

        const pts = [];
        for (let i = 0; i <= steps; i++) {
            const f = i / steps;
            const A = Math.sin((1 - f) * d) / Math.sin(d);
            const B = Math.sin(f * d) / Math.sin(d);
            const x = A * Math.cos(lat1) * Math.cos(lon1) + B * Math.cos(lat2) * Math.cos(lon2);
            const y = A * Math.cos(lat1) * Math.sin(lon1) + B * Math.cos(lat2) * Math.sin(lon2);
            const z = A * Math.sin(lat1) + B * Math.sin(lat2);
            const lat = toDeg(Math.atan2(z, Math.sqrt(x * x + y * y)));
            const lon = toDeg(Math.atan2(y, x));
            pts.push([lat, lon]);
        }
        return pts;
    }

    // Split any polyline that crosses ±180° into clean segments
    function splitAntimeridian(coords) {
        if (!coords || coords.length < 2) return [coords];
        const segments = [];
        let current = [coords[0]];

        for (let i = 1; i < coords.length; i++) {
            const prev = coords[i - 1];
            const next = coords[i];
            const dLng = next[1] - prev[1];

            if (Math.abs(dLng) > 180) {
                // Crosses ±180°
                const exitLng = prev[1] > 0 ? 180 : -180;
                const enterLng = -exitLng;
                const span = dLng > 0 ? (dLng - 360) : (dLng + 360);
                const t = span !== 0 ? (exitLng - prev[1]) / span : 0.5;
                const midLat = prev[0] + t * (next[0] - prev[0]);

                current.push([midLat, exitLng]);
                segments.push(current);
                current = [[midLat, enterLng], next];
            } else {
                current.push(next);
            }
        }
        if (current.length > 0) segments.push(current);
        return segments;
    }

    function getRouteSegments(mode, origin, current, dest) {
        let fullCoords = [];

        if (mode === 'SEA') {
            const leg1 = shortestSeaPath(origin, current);
            const leg2 = shortestSeaPath(current, dest);
            fullCoords = leg1.concat(leg2.slice(1));
        } else if (mode === 'AIR') {
            const leg1 = greatCirclePoints(origin, current, 14);
            const leg2 = greatCirclePoints(current, dest, 14);
            fullCoords = leg1.concat(leg2.slice(1));
        } else {
            // Keep overland routes along inland Java highway corridor if in Java
            const inJava = (pt) => pt[0] <= -5.5 && pt[0] >= -8.5 && pt[1] >= 105 && pt[1] <= 115;
            if (inJava(origin) && inJava(dest)) {
                const tolBrebes = [-6.89, 109.04];
                const tolNgawi = [-7.39, 111.44];
                const pts = [origin];
                if (origin[1] < 109 && current[1] > 109) pts.push(tolBrebes);
                pts.push(current);
                if (current[1] < 111.4 && dest[1] > 111.5) pts.push(tolNgawi);
                pts.push(dest);
                fullCoords = pts;
            } else {
                fullCoords = [origin, current, dest];
            }
        }

        return splitAntimeridian(fullCoords);
    }

    function getModeSvg(mode, size = 18) {
        if (mode === 'SEA') {
            return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/><path d="M12 10V4"/><path d="M12 4h3"/></svg>`;
        }
        if (mode === 'AIR') {
            return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>`;
        }
        return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>`;
    }

    return { getRouteSegments, getModeSvg };
})();
