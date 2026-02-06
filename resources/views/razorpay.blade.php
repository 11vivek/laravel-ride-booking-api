
<script src="{{ asset('js/razorpay.js') }}"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
var options = {
    key: "{{ env('RAZORPAY_KEY') }}",
    amount: "{{ $order['amount'] }}",
    order_id: "{{ $order['id'] }}",

    handler: function (response) {
        fetch('/payment/success', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify(response)
        });
    },

    modal: {
        ondismiss: function () {
            window.location.href = "/payment/cancel";
        }
    }
};

new Razorpay(options).open();
</script>
