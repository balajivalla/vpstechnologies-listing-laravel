<form method="POST" action="{{ url('cashfree/create-order') }}">
    @csrf

    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="number" name="amount" placeholder="Amount" required>

    <button type="submit">Pay Now</button>
</form>