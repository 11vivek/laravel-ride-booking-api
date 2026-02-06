@extends('layouts.app')

@section('content')
<div class="container">
    <h2>👤 My Profile</h2>

    <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
    <p><strong>Mobile:</strong> {{ Auth::user()->mobile }}</p>
    <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
    <p><strong>Joined:</strong> {{ Auth::user()->created_at->format('d M Y') }}</p>

    <a href="/ride/book">⬅ Back to Book Ride</a>
</div>
@endsection
