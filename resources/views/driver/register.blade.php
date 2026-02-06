<h2>🚗 Driver Registration</h2>

<form method="POST" enctype="multipart/form-data">
@csrf

<input name="name" placeholder="Name" required><br><br>
<input name="email" type="email" placeholder="Email" required><br><br>
<input name="mobile" placeholder="Mobile" required><br><br>
<textarea name="address" placeholder="Address"></textarea><br><br>

Blood Group: <input name="blood_group"><br><br>
Age: <input name="age"><br><br>
Nationality: <input name="nationality"><br><br>
Sex: <input name="sex"><br><br>

Aadhar: <input type="file" name="aadhar_file" required><br><br>
Driving License: <input type="file" name="dl_file" required><br><br>

<button>Register & Send OTP</button>
</form>
