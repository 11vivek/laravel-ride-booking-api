<h2>✏ Edit Profile</h2>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/driver/profile/send-otp">
@csrf
<button>Send OTP to Email</button>
</form>

<hr>

<form method="POST" action="/driver/profile/update">
@csrf

<input name="name" value="{{ $driver->name }}" placeholder="Name"><br><br>
<input name="mobile" value="{{ $driver->mobile }}" placeholder="Mobile"><br><br>
<input name="address" value="{{ $driver->address }}" placeholder="Address"><br><br>
<input name="age" value="{{ $driver->age }}" placeholder="Age"><br><br>
<input name="blood_group" value="{{ $driver->blood_group }}"><br><br>
<input name="nationality" value="{{ $driver->nationality }}"><br><br>

<input name="otp" placeholder="Enter Email OTP"><br><br>

<button>Update Profile</button>
</form>
