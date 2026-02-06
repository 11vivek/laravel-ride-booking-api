@extends('admin.layout')

@section('content')

<h3>All Rides</h3>

<table>
    <tr>
        <th>ID</th>
        <th>Passenger ID</th>
        <th>Driver ID</th>
        <th>Status</th>
        <th>Action</th>
        <th>Email Send</th>
    </tr>

    @foreach($rides as $ride)
    <tr>
        <td>{{ $ride->id }}</td>
        <td>{{ $ride->passenger_id }}</td>
        <td>{{ $ride->driver_id ?? 'Not Assigned' }}</td>
        <td>{{ ucfirst($ride->status) }}</td>
        <td>
            <a href="/admin/rides/{{ $ride->id }}">View</a>
             {{-- APPROVE BUTTON --}}
            @if($ride->status == 'pending')
                <form method="POST" action="/admin/ride/approve/{{ $ride->id }}" style="margin-top:5px;">
                    @csrf
                    <button type="submit">Approve Ride</button>
                </form>
            @endif
        </td>
        <td>
            <!-- @if($ride->status == 'completed') -->
                <form method="POST" action="/admin/send-invoice/{{ $ride->id }}">
                    @csrf
                    <button style="background:#28a745;color:white">
                        Send Invoice
                    </button>
                </form>
            <!-- @else
                N/A
            @endif -->
    </tr>
    @endforeach

</table>

@endsection
