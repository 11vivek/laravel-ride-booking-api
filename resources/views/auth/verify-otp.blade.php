@extends('layouts.app')

@section('content')
<div class="container">
    <h2>🔐 OTP Verification</h2>

    {{-- Errors --}}
    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    {{-- Success --}}
    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('otp.verify') }}">
        @csrf
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <br><br>
        <button type="submit">Verify OTP</button>
    </form>

    <br>

    <form method="POST" action="{{ route('otp.resend') }}">
        @csrf
        <button type="submit">🔁 Resend OTP</button>
    </form>

    <p id="timer"></p>
</div>

<script>
let time = 30; // 5 minutes
let timer = setInterval(() => {
    let min = Math.floor(time / 60);
    let sec = time % 60;
    document.getElementById('timer').innerText =
        `OTP expires in ${min}:${sec < 10 ? '0'+sec : sec}`;
    time--;
    if (time < 0) clearInterval(timer);
}, 1000);
</script>
@endsection

