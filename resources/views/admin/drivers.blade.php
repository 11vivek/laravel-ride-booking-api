<h2>Driver Verification</h2>

<table border="1">
<tr>
<th>Name</th>
<th>Email</th>
<th>Aadhar</th>
<th>DL</th>
<th>Status</th>
<th>Action</th>
</tr>

@foreach($drivers as $d)
<tr>
<td>{{ $d->name }}</td>
<td>{{ $d->email }}</td>

<td><a href="/storage/{{ $d->aadhar_file }}" target="_blank">View</a></td>
<td><a href="/storage/{{ $d->dl_file }}" target="_blank">View</a></td>

<td>{{ $d->status }}</td>

<td>
@if($d->status=='pending')
<a href="/admin/driver/approve/{{ $d->id }}">Approve</a> |
<a href="/admin/driver/reject/{{ $d->id }}">Reject</a>
@endif
</td>
</tr>
@endforeach
</table>
