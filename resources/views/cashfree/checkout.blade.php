<x-frontend>
    <div class="container py-5" style="padding-top: 150px; padding-bottom: 150px;">
        
        <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>


        <h2>Pay ₹{{ $order['order_amount'] }}</h2>

        <button id="payBtn">Pay Now</button>

    </div>
    <script>
        const cashfree = Cashfree({
            mode: "{{ config('cashfree.environment') === 'production' ? 'production' : 'sandbox' }}"
        });

        document.getElementById("payBtn").onclick = function () {
            cashfree.checkout({
                paymentSessionId: "{{ $order['payment_session_id'] }}",
                redirectTarget: "_self"
            }).then(result => {
                console.log("Cashfree Result:", result);

                if (result.paymentDetails) {
                    alert("Payment completed. Status: " + result.paymentDetails.paymentStatus);
                }
            }).catch(error => {
                console.error("Cashfree Error:", error);
                alert("Payment failed");
            });
        };
    </script>
    <script>
        /* const cashfree = Cashfree({
            mode: "{{ config('cashfree.environment') === 'production' ? 'production' : 'sandbox' }}"
        });

        document.getElementById("payBtn").onclick = function () {
            cashfree.checkout({
                paymentSessionId: "{{ $order['payment_session_id'] }}"
            });
        }; */
    </script>

    <script>

    /* document.getElementById("payBtn").onclick = function () {
        const config = {
        environment: "{{ config('cashfree.environment') }}",
        orderToken: "{{-- $data['payment_session_id'] --}}",
        orderId: "{{-- $data['order_id'] --}}",
        customerEmail: "{{-- $data['customer_details']['customer_email'] --}}",
        customerPhone: "{{-- $data['customer_details']['customer_phone'] --}}",
        customerName: "{{-- $data['customer_details']['customer_name'] --}}"
        };

        const cf = Cashfree(config);
        cf.initiatePayment();
    }; */
    </script>
</x-frontend>