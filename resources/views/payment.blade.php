<h2>Confirm Payment</h2>

<p><b>Pickup:</b> {{ session('ride')['pickup_address'] ?? 'N/A' }}</p>
<p><b>Destination:</b> {{ session('ride')['dest_address'] ?? 'N/A' }}</p>

<p><b>Fare:</b> ₹ {{ session('ride')['fare_amount'] ?? 10 }}</p>
<p><b>Distance in KM:</b> {{ session('ride')['distance_km'] ?? 'N/A' }}</p>

<form method="POST" action="/payment/initiate">
@csrf

<input type="hidden" name="amount" value="{{ session('ride')['fare_amount'] ?? 0 }}">
<input type="hidden" name="ride_id" value="{{ session('ride')['ride_id'] ?? '' }}">

<label>
    <input type="radio" name="method" value="upi" required> UPI / QR
</label><br>

<label>
    <input type="radio" name="method" value="cash"> Cash
</label><br><br>

<button type="submit">Proceed to Pay</button>
</form>
