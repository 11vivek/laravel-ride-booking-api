<h2>⏳ Waiting for Admin Approval</h2>
<p>Please wait... Admin is verifying your documents.</p>

<script>
setInterval(function(){
    fetch('/driver/check-status')
    .then(res => res.json())
    .then(data => {
        if(data.approved){
            window.location.href = "/driver/dashboard";
        }
    })
},3000); // every 3 seconds
</script>