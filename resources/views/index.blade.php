<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RazorPay payment Gateway</title>
</head>
<body>
    <h3>Payment</h3>
    <form action="{{ route('payment')}}" method="Post">
        @csrf
        Amount <input type="text" name="amount" id="amount">
    <button>Pay</button>
    </form>
</body>
</html>