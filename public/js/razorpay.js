var options = {
    "key": "{{ config('services.razorpay.key') }}",
    "amount": "{{ $order['amount'] }}",
    "currency": "INR",
    "name": "Ride Booking",
    "description": "Ride Payment",
    "order_id": "{{ $order['id'] }}",

    "handler": function (response){
        document.getElementsByName('razorpay_payment_id')[0].value = response.razorpay_payment_id;
        document.getElementsByName('razorpay_order_id')[0].value = response.razorpay_order_id;
        document.getElementsByName('razorpay_signature')[0].value = response.razorpay_signature;

        document.forms['razorpay-success'].submit();
    }
};
var rzp = new Razorpay(options);
rzp.open();
