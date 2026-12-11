<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Booking Failed</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f6f6f6; padding:20px;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:6px; padding:20px;">
                    
                    <tr>
                        <td style="text-align:center;">
                            <h2 style="color:#d9534f;">❌ Booking Failed</h2>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <p>Hello {{ $appointment->customer?->name ?? 'Customer' }},</p>

                            <p>
                                Unfortunately, your booking could not be completed.
                            </p>

                            @if($reason)
                                <p style="color:#d9534f;">
                                    <strong>Reason:</strong> {{ $reason }}
                                </p>
                            @endif

                            <hr>

                            <h4>Booking Details</h4>

                            <p>
                                <strong>Service:</strong> {{ $appointment->title }} <br>
                                <strong>Date:</strong> {{ $appointment->start_date }} <br>
                                <strong>Time:</strong> {{ $appointment->start_time }} – {{ $appointment->end_time }} <br>
                                <strong>Vendor:</strong> {{ $appointment->vendor?->name ?? 'N/A' }}
                            </p>

                            <p>
                                No payment has been captured for this booking.
                            </p>

                            <p>
                                You may try booking again or contact support if the issue persists.
                            </p>

                            <p style="margin-top:30px;">
                                Thanks,<br>
                                <strong>{{ config('app.name') }}</strong>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>