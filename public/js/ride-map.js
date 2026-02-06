/* =====================================================
   GLOBAL VARIABLES
===================================================== */
let map;
let pickupMarker = null;
let destMarker = null;
let routeControl = null;

let driverMarker = null;
let driverPath = [];
let driverIndex = 0;

let isPickupSet = false;
let isDestSet = false;

let lightMap, darkMap, isDark = false;

/* =====================================================
   MAP INIT
===================================================== */
document.addEventListener("DOMContentLoaded", () => {

    map = L.map('map').setView([28.6139, 77.2090], 14);

    lightMap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    darkMap = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '© CartoDB'
    });

    map.on('click', onMapClick);

    autoDetectPickup();
    inputHandlers();
});

/* =====================================================
   DARK MODE
===================================================== */
function toggleMap() {
    if (isDark) {
        map.removeLayer(darkMap);
        lightMap.addTo(map);
    } else {
        map.removeLayer(lightMap);
        darkMap.addTo(map);
    }
    isDark = !isDark;
}

/* =====================================================
   MAP CLICK LOGIC
===================================================== */
function onMapClick(e) {

    if (!isPickupSet) {
        setPickup(e.latlng.lat, e.latlng.lng);
        reverseGeocode(e.latlng.lat, e.latlng.lng, 'pickup_input','pickup_address');
        return;
    }

    if (!isDestSet) {
        setDestination(e.latlng.lat, e.latlng.lng);
        reverseGeocode(e.latlng.lat, e.latlng.lng, 'dest_input','dest_address');
        drawRoute();
    }
}

/* =====================================================
   AUTO GPS PICKUP
===================================================== */
function autoDetectPickup() {
    if (!navigator.geolocation) return;

    navigator.geolocation.getCurrentPosition(
        pos => {
            setPickup(pos.coords.latitude, pos.coords.longitude);
            reverseGeocode(pos.coords.latitude, pos.coords.longitude, 'pickup_input','pickup_address');
            map.setView([pos.coords.latitude, pos.coords.longitude], 16);
        },
        () => {
            document.getElementById('pickup_input').placeholder =
                "Enter pickup manually";
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}

/* =====================================================
   PICKUP MARKER (100% SMOOTH)
===================================================== */
function setPickup(lat, lng) {

    if (pickupMarker) map.removeLayer(pickupMarker);

    pickupMarker = L.marker([lat, lng], {
        draggable: true,
        autoPan: true
    }).addTo(map)
      .bindPopup("📍 Pickup")
      .openPopup();

    updatePickupInputs(lat, lng);
    isPickupSet = true;

    pickupMarker.on('dragend', e => {

    let p = e.target.getLatLng();

    snapToRoad(p.lat, p.lng, (lat, lng) => {

        // update pickup marker
        pickupMarker.setLatLng([lat, lng]);
        updatePickupInputs(lat, lng);
        reverseGeocode(lat, lng, 'pickup_input', 'pickup_address');

        // 🔥 VERY IMPORTANT FIX
        resetDriver();              // remove old driver
        startDriverToPickup();      // start fresh driver route

        drawRoute();
    });
});


    startDriverToPickup();
}

function updatePickupInputs(lat, lng) {
    pickup_lat.value = lat;
    pickup_lng.value = lng;
}



/* =====================================================
   DESTINATION MARKER (FIXED & SMOOTH)
===================================================== */
function setDestination(lat, lng) {

    if (destMarker) map.removeLayer(destMarker);

    destMarker = L.marker([lat, lng], {
        draggable: true,
        autoPan: true
    }).addTo(map)
      .bindPopup("🏁 Destination")
      .openPopup();

    dest_lat.value = lat;
    dest_lng.value = lng;
    isDestSet = true;

    destMarker.on('dragend', e => {
        let p = e.target.getLatLng();
        snapToRoad(p.lat, p.lng, (slat, slng) => {
            destMarker.setLatLng([slat, slng]);
            dest_lat.value = slat;
            dest_lng.value = slng;
            reverseGeocode(slat, slng, 'dest_input', 'dest_address');
            drawRoute();
        });
    });
}

/* =====================================================
   INPUT HANDLERS
===================================================== */
function inputHandlers() {

    /* ================= PICKUP MANUAL ================= */
    pickup_input.addEventListener('change', function () {

        geocode(this.value, (lat, lng) => {

            snapToRoad(lat, lng, (slat, slng) => {

                setPickup(slat, slng);
                map.setView([slat, slng], 16);

                reverseGeocode(
                    slat,
                    slng,
                    'pickup_input',
                    'pickup_address'
                );

                resetDriver();
                startDriverToPickup();
            });
        });
    });

    /* ================= DESTINATION MANUAL ================= */
    dest_input.addEventListener('change', function () {

        if (!pickupMarker) {
            alert("Please select pickup first");
            return;
        }

        geocode(this.value, (lat, lng) => {

            snapToRoad(lat, lng, (slat, slng) => {

                setDestination(slat, slng);   // 🔥 THIS WAS MISSING
                map.setView([slat, slng], 16);

                reverseGeocode(
                    slat,
                    slng,
                    'dest_input',
                    'dest_address'
                );

                drawRoute();
            });
        });
    });
}

function softZoomToRoute() {
    if (!pickupMarker || !destMarker) return;

    let bounds = L.latLngBounds([
        pickupMarker.getLatLng(),
        destMarker.getLatLng()
    ]);

    map.fitBounds(bounds, {
        padding: [200, 200],   // 👈 30% type feel
        maxZoom: 15            // 👈 over zoom prevent
    });
}
/* =====================================================
   ROUTE + ETA + FARE
===================================================== */
function drawRoute() {

    if (!pickupMarker || !destMarker) return;

    if (routeControl) {
        map.removeControl(routeControl);
        routeControl = null;
    }

    routeControl = L.Routing.control({
        waypoints: [
            pickupMarker.getLatLng(),
            destMarker.getLatLng()
        ],
        addWaypoints: false,
        draggableWaypoints: false,
        fitSelectedRoutes: false,   // 🔥 STOP AUTO ZOOM
        routeWhileDragging: false,  // 🔥 STOP CONTINUOUS RECENTER
        createMarker: () => null
    }).addTo(map);

    routeControl.on('routesfound', e => {

        let route = e.routes[0];
        let km = (route.summary.totalDistance / 1000).toFixed(2);
        let etaMinutes = Math.round((km / 30) * 60);
        let fareAmount = Math.round(30 + km * 10);
        document.getElementById('distance').innerText = km;
        document.getElementById('eta').innerText = etaMinutes;
        document.getElementById('fare').innerText = fareAmount;

        document.getElementById('distance_km').value = km;
        document.getElementById('fare_amount').value = fareAmount;
        softZoomToRoute(); // 👈 ADD THIS LINE


        trafficETA(
            pickupMarker.getLatLng().lat,
            pickupMarker.getLatLng().lng,
            destMarker.getLatLng().lat,
            destMarker.getLatLng().lng
        );

    });
}

function trafficETA(pLat, pLng, dLat, dLng) {

    fetch(`/traffic-eta?pLat=${pLat}&pLng=${pLng}&dLat=${dLat}&dLng=${dLng}`)
    .then(res => res.json())
    .then(data => {
        if (data.duration_in_traffic) {
            let mins = Math.round(data.duration_in_traffic / 60);
            document.getElementById('eta').innerText = mins;
        }
    });
}

function resetDriver() {
    if (driverMarker) {
        map.removeLayer(driverMarker);
        driverMarker = null;
    }
    driverPath = [];
    driverIndex = 0;
}


/* =====================================================
   DRIVER → PICKUP ANIMATION
===================================================== */
const driverIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/1048/1048313.png',
    iconSize: [40, 40]
});

function startDriverToPickup() {

    if (!pickupMarker) return;

    resetDriver(); // safety: remove any existing driver

    let pickup = pickupMarker.getLatLng();
    let start = generateNearby(pickup.lat, pickup.lng);

    L.Routing.control({
        waypoints: [
            L.latLng(start[0], start[1]),
            pickup
        ],
        addWaypoints: false,
        show: false,
        createMarker: () => null
    }).on('routesfound', e => {

        driverPath = e.routes[0].coordinates;

        if (driverPath.length > 0) {
            animateDriver();
        }
    }).addTo(map);
}


function animateDriver() {

    if (driverMarker) map.removeLayer(driverMarker);

    let i = 0;
    driverMarker = L.marker(driverPath[0], { icon: driverIcon }).addTo(map);

    let interval = setInterval(() => {
        i++;
        if (i >= driverPath.length) {
            clearInterval(interval);
            driverMarker.bindPopup("🚕 Driver arrived").openPopup();
            return;
        }
        driverMarker.setLatLng(driverPath[i]);
    }, 500);
}

function generateNearby(lat, lng) {
    return [
        lat + (Math.random() - 0.5) / 500,
        lng + (Math.random() - 0.5) / 500
    ];
}

/* =====================================================
   SNAP TO ROAD (MAGNETIC)
===================================================== */
function snapToRoad(lat, lng, callback) {
    fetch(`https://router.project-osrm.org/nearest/v1/driving/${lng},${lat}`)
        .then(r => r.json())
        .then(d => {
            if (d.waypoints.length) {
                callback(
                    d.waypoints[0].location[1],
                    d.waypoints[0].location[0]
                );
            }
        });
}

/* =====================================================
   GEOCODING (FREE)
===================================================== */
function geocode(address, callback) {
    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}`)
        .then(r => r.json())
        .then(d => {
            if (d.length) callback(+d[0].lat, +d[0].lon);
            else alert("Location not found");
        });
}

// function reverseGeocode(lat, lng, inputId, hiddenId = null) {
//     fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
//         .then(res => res.json())
//         .then(data => {
//             if (data.display_name) {
//                 document.getElementById(inputId).value = data.display_name;

//                 if (hiddenId) {
//                     document.getElementById(hiddenId).value = data.display_name;
//                 }
//             }
//         });
// }

function reverseGeocode(lat, lng, inputId, hiddenId = null) {
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {

            if (!data.address) return;

            let addr = data.address;

            // 🔥 SMART LANDMARK PICK
            let landmark =
                addr.suburb ||
                addr.neighbourhood ||
                addr.road ||
                addr.building ||
                addr.shop ||
                addr.amenity ||
                addr.city ||
                data.display_name;

            document.getElementById(inputId).value = landmark;

            if (hiddenId) {
                document.getElementById(hiddenId).value = data.display_name;
            }
        });
}

