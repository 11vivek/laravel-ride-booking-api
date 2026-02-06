# 🚕 Ride Booking System – Complete README (Laravel)

This README documents the FULL project flow step‑by‑step so you can revise anytime.

---

# 📌 PROJECT OVERVIEW

Uber‑style Ride Booking System with:

* User Registration + OTP
* Driver Registration + Admin Approval
* Ride Booking + Fare Calculation
* Razorpay/Cash Payment
* Driver Assignment (Auto Nearby)
* Driver Dashboard (Earnings + Online Toggle)
* Invoice PDF + Email
* Webhooks + Payment Tracking

---

# 🧱 DATABASE STRUCTURE

## Users Table

Stores passengers + login users.

Important columns:

* id
* name
* email
* password
* role (admin / user / driver)

---

## Drivers Table

Driver profile created after user registration.

Columns:

* id
* user_id (FK users)
* name
* mobile
* address
* aadhar_image
* license_image
* blood_group
* age
* nationality
* sex
* status (pending/approved/rejected)
* is_online (0/1)

Flow:
Driver registers → Admin approves → Driver dashboard unlock.

---

## Rides Table

Core booking table.

Columns:

* id
* passenger_id
* driver_id
* pickup_address
* dest_address
* pickup_lat
* pickup_lng
* dest_lat
* dest_lng
* distance_km
* fare_amount
* status (pending/assigned/confirmed/completed/cancelled)
* payment_status (pending/paid/failed)
* completed_at

---

## Payments Table

Stores all payment attempts.

Columns:

* id
* ride_id
* user_id
* method (cash/upi/card)
* transaction_id
* amount
* currency
* status (pending/paid/failed)
* payload (JSON)

---

# 👤 USER FLOW

## Step 1 – Register

User registers normally.

## Step 2 – Book Ride

User selects:

* Pickup
* Destination

JS calculates:

* distance
* fare

Then redirect to payment page.

---

# 💰 PAYMENT FLOW

## Cash Payment

1. Ride created
2. Payment row created (pending)
3. payment_status = pending

## Razorpay Payment

1. Create Razorpay Order
2. User pays
3. Webhook verifies
4. Update payments + ride

Ride updated:

```
payment_status = paid
```

---

# 🧠 AUTO DRIVER ASSIGNMENT

When payment success:

System finds driver:

```
Driver::where('is_online',1)
    ->where('status','approved')
    ->inRandomOrder()
    ->first();
```

Ride updated:

```
status = assigned
```

---

# 👨‍✈️ DRIVER FLOW

## Registration

Driver fills:

* Aadhar upload
* License upload
* Age
* Blood group
* Nationality

OTP sent to email.

Driver sees:

```
/driver/waiting
```

Until admin approval.

---

## Admin Approval

Admin panel:

* View drivers
* Approve / Reject

After approval → driver dashboard opens.

---

# 📊 DRIVER DASHBOARD

Shows:

* Online/Offline Toggle (AJAX)
* Today Earnings
* Total Earnings
* Total Rides
* Monthly Earnings Chart
* Last 20 completed rides

Toggle updates DB without refresh.

---

# 🚗 RIDE LIFECYCLE

1️⃣ User books ride
status = pending

2️⃣ Payment success
status = assigned

3️⃣ Driver accepts
status = confirmed

4️⃣ Driver completes
status = completed
completed_at saved

5️⃣ Email invoice auto sent

---

# 📧 INVOICE SYSTEM

When ride completed:

* PDF generated (Unicode Hindi supported)
* Email sent to user automatically

Admin can also send invoice manually.

---

# 📡 WEBHOOK FLOW

Razorpay webhook endpoint:

Handles:

* payment.captured
* payment.failed

Updates:

* payments table
* rides.payment_status

Transaction ID always stored.

---

# 🔐 SECURITY FEATURES

* CSRF protection
* OTP verification
* Admin approval gate
* Webhook signature verification

---

# 🎯 FINAL SYSTEM FLOW

User → Book → Pay → Driver Auto Assigned → Ride Completed → Invoice Sent

Driver → Register → OTP → Admin Approve → Go Online → Accept Ride → Earn Money

Admin → Approve Drivers → Monitor Rides → Send Invoice

---

# 🏁 YOU BUILT A FULL UBER CLONE CORE 🎉

You now understand:

* Payments
* Webhooks
* OTP
* Email
* PDF
* Driver logic
* Admin approval
* AJAX
* Real‑time toggles

This README is your revision guide 💪
