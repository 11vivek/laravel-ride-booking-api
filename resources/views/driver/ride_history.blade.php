<h2>📜 All Completed Rides</h2>

<table border="1" cellpadding="8" width="100%">
<tr style="background:#f2f2f2">
    <th>ID</th>
    <th>Pickup</th>
    <th>Destination</th>
    <th>Fare</th>
    <th>Date</th>
</tr>

@foreach($rides as $ride)
<tr>
    <td>#{{ $ride->id }}</td>
    <td>{{ $ride->pickup_address }}</td>
    <td>{{ $ride->dest_address }}</td>
    <td>₹{{ $ride->fare_amount }}</td>
    <td>{{ $ride->created_at->format('d M Y') }}</td>
</tr>
@endforeach
</table>

<br>

<a href="/driver/dashboard">
    <button style="padding:8px 20px">Back to Dashboard</button>
</a>
{{ $rides->links() }}
