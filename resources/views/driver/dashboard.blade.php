@if(!isset($driver))
    <h3 style="color:red">Driver profile not found</h3>
    <a href="/driver/waiting">Go to verification page</a>
    @php return; @endphp
@endif

<div style="display:flex;justify-content:space-between;align-items:center">

<h2>🚕 Driver Dashboard</h2>

@if(isset($driver))
    @if($driver->is_online)
        <button id="toggleBtn" style="background:green;color:#fff;padding:8px 16px">
            🟢 ONLINE
        </button>
    @else
        <button id="toggleBtn" style="background:red;color:#fff;padding:8px 16px">
            🔴 OFFLINE
        </button>
    @endif
@endif

<!-- <label class="switch">
    <input type="checkbox" id="onlineToggle"
        {{ $driver && $driver->is_online ? 'checked' : '' }}>
    <span class="slider round"></span>
</label> -->

<!-- <p id="statusText">
    {{ $driver && $driver->is_online ? '🟢 Online' : '🔴 Offline' }}
</p> -->

</div>


<hr>

<h3>📊 Driver Statistics</h3>

<hr>

<h3>📈 Monthly Earnings</h3>

<canvas id="earningsChart" height="100"></canvas>

<div style="display:flex; gap:20px; margin-bottom:20px">

    <div style="padding:15px;background:#f5f5f5;border-radius:8px">
        <h4>💰 Today Earnings</h4>
        <h2>₹ {{ $todayEarnings }}</h2>
    </div>

    <div style="padding:20px;border:1px solid #ddd;width:250px">
        <h2>🚗 {{ $totalRides }}</h2>
        <p>Total Completed Rides</p>
    </div>

    <div style="padding:20px;border:1px solid #ddd;width:250px">
        <h2>💰 ₹{{ $totalEarnings }}</h2>
        <p>Total Earnings</p>
    </div>

</div>


<h2>🚗 Driver Dashboard</h2>

<a href="/driver/profile">👤 View Profile</a> |
<a href="/driver/profile/edit">✏ Edit Profile</a> |
<a href="/driver/rides">📍 Live Rides</a>

<hr>

<h3>Welcome {{ $driver->name }}</h3>
<p>Status : <b style="color:green">{{ $driver->status }}</b></p>

<hr>
<h3>📜 Recent Completed Rides</h3>

@if($recentRides->count() > 0)
<table border="1" cellpadding="8" width="100%">
<tr style="background:#f2f2f2">
    <th>Ride ID</th>
    <th>Pickup</th>
    <th>Destination</th>
    <th>Fare</th>
    <th>Date</th>
</tr>

@foreach($recentRides as $ride)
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
<a href="/driver/rides/history">
    <button style="padding:8px 20px">View More →</button>
</a>

@else
<p>No completed rides yet</p>
@endif
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let monthlyData = @json($monthlyData);

// Months labels
let months = [
    'Jan','Feb','Mar','Apr','May','Jun',
    'Jul','Aug','Sep','Oct','Nov','Dec'
];

let earnings = [];

// 12 months fill (if no data → 0)
for(let i=1;i<=12;i++){
    earnings.push(monthlyData[i] ?? 0);
}

const ctx = document.getElementById('earningsChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Monthly Earnings ₹',
            data: earnings,
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive:true,
        plugins:{
            legend:{display:true}
        }

    }
});


// document.getElementById('onlineToggle').addEventListener('change', function() {

//     fetch('/driver/toggle-online', {
//         method:'POST',
//         headers:{
//             'X-CSRF-TOKEN':'{{ csrf_token() }}',
//             'Content-Type':'application/json'
//         }
//     })
//     .then(res=>res.json())
//     .then(data=>{
//         document.getElementById('statusText').innerText =
//             data.status === 'online' ? '🟢 Online' : '🔴 Offline';
//     });

// });

// document.getElementById('onlineToggle').addEventListener('change', function() {

//     fetch('/driver/toggle-online', {
//         method: 'POST',
//         headers: {
//             'X-CSRF-TOKEN': '{{ csrf_token() }}',
//             'Content-Type': 'application/json'
//         }
//     })
//     .then(res => res.json())
//     .then(data => {
//         if(data.is_online){
//             document.getElementById('statusText').innerText = '🟢 Online';
//         }else{
//             document.getElementById('statusText').innerText = '🔴 Offline';
//         }
//     });

// });

</script>

@if(isset($driver))
<script>
document.getElementById("toggleBtn").onclick = function () {

    fetch("/driver/toggle-online", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        }
    })
    .then(res => res.json())
    .then(res => {
        if(res.is_online){
            toggleBtn.innerHTML = "🟢 ONLINE";
            toggleBtn.style.background = "green";
        }else{
            toggleBtn.innerHTML = "🔴 OFFLINE";
            toggleBtn.style.background = "red";
        }
    });

}
</script>
@endif


