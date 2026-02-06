@extends('admin.layout')

@section('content')

<h2 style="margin-bottom:10px">🚕 Driver Dashboard</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10" width="100%">
<tr style="background:#f2f2f2">
    <th>Ride ID</th>
    <th>Pickup</th>
    <th>Destination</th>
    <th>Status</th>
    <th>Map</th>
    <th>Action</th>
</tr>

@forelse($rides as $ride)
<tr>
    <td>#{{ $ride->id }}</td>

    <td>{{ $ride->pickup_address }}</td>

    <td>{{ $ride->dest_address }}</td>

    <td>
        <strong>{{ ucfirst($ride->status) }}</strong>
    </td>

    <td>
        <a href="https://www.google.com/maps/dir/?api=1
        &origin={{ urlencode($ride->pickup_address) }}
        &destination={{ urlencode($ride->dest_address) }}
        &travelmode=driving"
        target="_blank">
        🗺 Open in Google Maps
        </a>
    </td>

    <td>
        {{-- STEP 1: ACCEPT RIDE --}}
        @if($ride->status === 'assigned')
            <form method="POST" action="{{ url('/driver/ride/confirm/'.$ride->id) }}">
                @csrf
                <button style="background:#007bff;color:#fff;padding:6px 12px">
                    Accept Ride
                </button>
            </form>

        {{-- STEP 2: COMPLETE RIDE --}}
        @elseif($ride->status === 'confirmed' && !$ride->driver_completed)
            <form method="POST" action="{{ url('/driver/ride/complete/'.$ride->id) }}">
                @csrf
                <button style="background:green;color:#fff;padding:6px 12px">
                    Complete Ride
                </button>
            </form>

        {{-- DONE --}}
        @elseif($ride->status === 'completed')
            <span style="color:green">✔ Completed</span>

        @else
            <span style="color:gray">Waiting</span>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="6" align="center">No rides available</td>
</tr>
@endforelse

</table>

@endsection
