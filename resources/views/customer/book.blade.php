<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book a Ride</title>

    <!-- ================= LEAFLET CSS ================= -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css"/>

    <!-- ================= PAGE CSS ================= -->
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 900px;
            margin: auto;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
        #map {
            height: 500px; /* ❗ MOST IMPORTANT */
            width: 100%;
            margin: 15px 0;
            border-radius: 10px;
        }
        button {
            padding: 8px 14px;
            cursor: pointer;
            margin-bottom: 10px;
        }
        /* ================= MAP CURSOR FIX ================= */

/* Normal map cursor */
#map {
    cursor: grab;
}

/* When user clicks map */

#map { cursor: grab; }
#map:active { cursor: grabbing; }
.leaflet-marker-icon { cursor: grab !important; }
.leaflet-marker-icon:active,
.leaflet-dragging .leaflet-marker-icon { cursor: grabbing !important; }

    </style>
</head>
<body>

<div class="container">
        @auth
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <div>
        👋 Welcome, <strong>{{ Auth::user()->name }}</strong><br>
        <small>Role: {{ Auth::user()->role }}</small>
    </div>

    <div>
        <a href="{{ route('profile') }}">My Profile</a> |
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</div>
@endauth
    <h2>Book a Ride</h2>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <!-- ================= INPUTS ================= -->
    <label>Pickup Location</label>
    <input type="text" id="pickup_input" placeholder="Fetching your current location...">

    <label>Destination</label>
    <input type="text" id="dest_input" placeholder="Where do you want to go?">

    <button type="button" onclick="toggleMap()">🌙 Dark Mode</button>

    <!-- ================= MAP ================= -->
    <div id="map"></div>

    <!-- ================= INFO ================= -->
    <p><strong>Distance:</strong> <span id="distance">0</span> km</p>
    <p><strong>ETA:</strong> <span id="eta">0</span> mins</p>
    <p><strong>Fare:</strong> ₹ <span id="fare">0</span></p>

    <!-- ================= BOOK FORM ================= -->
    <form method="POST" action="/ride/book" id="rideForm">
        @csrf
        <input type="hidden" name="pickup_lat" id="pickup_lat">
        <input type="hidden" name="pickup_lng" id="pickup_lng">
        <input type="hidden" name="dest_lat" id="dest_lat">
        <input type="hidden" name="dest_lng" id="dest_lng">
        <input type="hidden" name="pickup_address" id="pickup_address">
        <input type="hidden" name="dest_address" id="dest_address">
        <input type="hidden" name="distance_km" id="distance_km">
        <input type="hidden" name="fare_amount" id="fare_amount">

        <button type="submit">Book Ride</button>
    </form>

    <!-- ================= CUSTOMER RIDES ================= -->
    @if(isset($rides) && count($rides) > 0)
        <h3>Your Rides</h3>

        <table border="1" cellpadding="5" width="100%">
            <tr>
                <th>ID</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            @foreach($rides as $ride)
                <tr>
                    <td>{{ $ride->id }}</td>
                    <td>{{ ucfirst($ride->status) }}</td>
                    <td>
                        @if($ride->status === 'confirmed' && !$ride->passenger_completed)
                            <form method="POST" action="/customer/ride/complete/{{ $ride->id }}">
                                @csrf
                                <button type="submit">Complete Ride</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
</div>

<!-- ================= LEAFLET JS ================= -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<!-- ================= YOUR MAP LOGIC ================= -->
<script src="{{ asset('js/ride-map.js') }}"></script>

</body>
</html>