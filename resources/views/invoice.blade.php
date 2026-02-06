<style>
@font-face + Unicode font {
    font-family: 'Noto';
    src: url("{{ storage_path('fonts/NotoSansDevanagari-Regular.ttf') }}") format("truetype");
    font-weight: normal;
    font-style: normal;
}

body {
    font-family: 'Noto', sans-serif;
    font-size: 14px;
}
</style>
<h2>Ride Invoice</h2>

<p>Ride ID : {{ $ride->id }}</p>
<p>Pickup Latitude : {{ $ride->pickup_lat }}</p>
<p>Pickup Longitude : {{ $ride->pickup_lng }}</p>
<p>Pickup Address : {{ $ride->pickup_address }}</p>
<p>Destination Latitude : {{ $ride->dest_lat }}</p>
<p>Destination Longitude : {{ $ride->dest_lng }}</p>
<p>Destination Address : {{ $ride->dest_address }}</p>
<p>Distance : {{ $ride->distance_km }} KM</p>
<p>Amount : ₹{{ $ride->fare_amount }}</p>
<p>Passenger ID : {{ $ride->passenger_id }}</p>
<p>Payment Mode : {{ $ride->payment_mode }}</p>
<p>Payment Status : {{ ucfirst($ride->payment_status) }}</p>
<p>Status : {{ $ride->ride_status }}</p>

<br>
<p>Thanks for riding with us 🚖</p>