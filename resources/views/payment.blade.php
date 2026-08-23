<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
</head>
<body>
    <h1>
        Payment Processing....
    </h1>
   
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": "{{env('RAZORPAY_KEY')}}", // Enter the Key ID generated from the Dashboard
    "amount": "{{$amount}}", // Amount is in currency subunits. 
    "currency": "INR",
    "name": "Priyanshu Digital", //your business name
    "description": "Test Transaction",
    "handler": function(response){
       var pay_id = response.razorpay_payment_id;
       var order_id = response.razorpay_order_id;
       var sign = response.razorpay_signature;


      window.location.href = "{{route('razorpay.callback')}}?payid="+pay_id+"&orderid="+order_id+"&sign="+sign;

            // alert("Payment Successfull: " + pay_id);

    },
    "order_id": "{{$orderId}}", // This is a sample Order ID. Pass the `id` obtained in the response of Step 1
    "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information especially their phone number
        "name": "Shekhar", //your customer's name
        "email": "shekhar@gmail.com",
        "contact": "9090909090" //Provide the customer's phone number for better conversion rates 
    },
    "notes": {
        "address": "Razorpay Corporate Office"
    },
    "theme": {
        "color": "#3399cc"
    }
};
var rzp1 = new Razorpay(options);
    rzp1.open();
</script>
</body>
</html>