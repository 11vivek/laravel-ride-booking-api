<h2>All Rides</h2>

<table border="1">
<tr>
  <th>ID</th>
  <th>Status</th>
  <th>Passenger</th>
  <th>Driver</th>
</tr>

@foreach($rides as $ride)
<tr>
  <td>{{ $ride->id }}</td>
  <td>{{ $ride->status }}</td>
  <td>{{ $ride->passenger_id }}</td>
  <td>{{ $ride->driver_id }}</td>
</tr>
@endforeach
</table>
