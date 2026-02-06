<h2>All Rides</h2>

<table border="1">
<tr>
  <th>ID</th>
  <th>Status</th>
  <th>Passenger</th>
  <th>Driver</th>
  <th colspan="2">Passenger coordinates</th>
  <th colspan="2">Driver coordinates</th>
</tr>

@foreach($rides as $ride)
<tr>
  <td>{{ $ride->id }}</td>
  <td>{{ $ride->status }}</td>
  <td>{{ $ride->passenger_id }}</td>
  <td>{{ $ride->driver_id }}</td>
  <td>{{ $ride->pickup_lat }}</td>
  <td>{{ $ride->pickup_lng }}</td>
  <!-- <td>{{ $ride->pickup_address }}</td>  -->
  <td>{{ $ride->dest_lat }}</td>
  <td>{{ $ride->dest_lng }}</td>
  <!-- <td>{{ $ride->dest_address }}</td>  -->
</tr>
@endforeach
</table>
