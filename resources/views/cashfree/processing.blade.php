<x-frontend>
    <div class="container py-5 text-center">
        <h2>Processing Payment...</h2>
        <p>Please wait while we confirm your payment.</p>

        <div class="spinner-border text-primary mt-3"></div>

        <script>
            const orderId = "{{ $order_id }}";
            const paymentType = "{{ $paymentType }}"; // first_payment | final_payment

            const MAX_WAIT_TIME = 2 * 60 * 1000; // 2 minutes
            const startTime = Date.now();

            const poll = setInterval(() => {
                fetch(`/api/order-status/${orderId}?payment_type=${paymentType}`)
                    .then(res => res.json())
                    .then(data => {
                        //alert(JSON.stringify(data));
                        console.log(JSON.stringify(data));
                        // ✅ Success
                        if (data.status === 'PAID' || data.status === 'SUCCESS') {
                            clearInterval(poll);
                            window.location.href = `/booking/success/${orderId}/${data.appointment_id}?payment_type=${paymentType}`;
                            return;
                        }

                        // ❌ Hard failure
                        if (['FAILED', 'EXPIRED', 'CANCELLED'].includes(data.status)) {
                            clearInterval(poll);
                            window.location.href =
                                `/booking/failed/${orderId}/${data.appointment_id}?payment_type=${paymentType}`;
                            return;
                        }

                        // ⏳ Pending / user dropped
                        if (['PENDING', 'ACTIVE', 'CREATED'].includes(data.status)) {
                            
                            const elapsed = Date.now() - startTime;

                            // user abandoned / timeout
                            if (elapsed > MAX_WAIT_TIME) {
                                //alert(JSON.stringify(data));
                                console.log('PENDING');
                                console.log(JSON.stringify(data));
                                clearInterval(poll);
                                window.location.href =
                                    `/booking/failed/${orderId}/${data.appointment_id}?payment_type=${paymentType}`;
                            }
                        }
                    })
                    .catch(() => {
                        // Network error → treat as drop
                        clearInterval(poll);
                        window.location.href =
                            `/booking/failed/${orderId}/${appointmentId}?payment_type=${paymentType}`;//data.appointment_id;
                    });

            }, 3000);

            /* const poll = setInterval(() => {
                fetch(`/api/order-status/${orderId}`)
                    .then(res => res.json())
                    .then(data => {
                        alert(Json.stringify(data));
                        if (data.status === 'PAID') {
                            clearInterval(poll);
                            window.location.href = "/booking/success/" + orderId + "/" + data.appointment_id;
                        }

                        if (data.status === 'FAILED') {
                            clearInterval(poll);
                            window.location.href = "/booking/failed/" + orderId + "/" + data.appointment_id;
                        }


                    });
            }, 3000); */
        </script>
    </div>
</x-frontend>