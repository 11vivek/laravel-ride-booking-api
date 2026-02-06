@extends('admin.layout')

@section('content')

<h2>🚕 Ride Details</h2>

<hr>

<h4>Basic Information</h4>
<p><strong>Ride ID:</strong> {{ $ride->id }}</p>
<p><strong>Passenger ID:</strong> {{ $ride->passenger_id }}</p>
<p><strong>Driver ID:</strong> {{ $ride->driver_id ?? 'Not Assigned' }}</p>

<hr>

<h4>Pickup Location</h4>
<p>
    <strong>Address:</strong> {{ $ride->pickup_address }} <br>
    <strong>Latitude:</strong> {{ $ride->pickup_lat }} <br>
    <strong>Longitude:</strong> {{ $ride->pickup_lng }}
</p>

<h4>Destination Location</h4>
<p>
    <strong>Address:</strong> {{ $ride->dest_address }} <br>
    <strong>Latitude:</strong> {{ $ride->dest_lat }} <br>
    <strong>Longitude:</strong> {{ $ride->dest_lng }}
</p>

<hr>

<h4>Ride Status</h4>

<p>
    <strong>Status:</strong>
    <span style="font-weight:bold">
        {{ ucfirst($ride->status) }}
    </span>
</p>

<p>
    <strong>Passenger Completed:</strong>
    @if($ride->passenger_completed)
        <span style="color:green">Yes</span>
    @else
        <span style="color:red">No</span>
    @endif
</p>

<p>
    <strong>Driver Completed:</strong>
    @if($ride->driver_completed)
        <span style="color:green">Yes</span>
    @else
        <span style="color:red">No</span>
    @endif
</p>

<hr>

{{-- FINAL STATUS MESSAGE --}}
@if($ride->passenger_completed && $ride->driver_completed)
    <p style="color:green; font-size:16px;">
        ✅ <strong>Ride Fully Completed</strong>
    </p>
@else
    <p style="color:orange; font-size:16px;">
        ⏳ <strong>Ride In Progress / Awaiting Completion</strong>
    </p>
@endif

<hr>

{{-- ADMIN ACTION --}}
@if($ride->status == 'pending')
<form method="POST" action="/admin/ride/approve/{{ $ride->id }}">
    @csrf
    <button style="padding:8px 14px; background:#007bff; color:#fff; border:none; cursor:pointer">
        ✅ Approve Ride
    </button>
</form>
@endif

<br>

<a href="/admin/rides">⬅ Back to Ride List</a>

@endsection