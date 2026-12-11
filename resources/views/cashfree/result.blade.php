<!DOCTYPE html>
<html>
<head>
    <title>Payment Result</title>
</head>
<body>

<h2>Payment Result</h2>

<p><strong>Order ID:</strong> {{ $order_id }}</p>
<p><strong>Status:</strong> {{ $status }}</p>

@if(isset($order))
    <pre>{{ json_encode($order, JSON_PRETTY_PRINT) }}</pre>
@endif

</body>
</html>