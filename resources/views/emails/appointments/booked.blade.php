<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Appointment Booked</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;color:#333;background:#f6f8fa;margin:0}
    .wrap{max-width:700px;margin:24px auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 6px 18px rgba(0,0,0,.06)}
    .header{background:#0d6efd;color:#fff;padding:18px 24px}
    .content{padding:24px}
    .meta{background:#f1f5f9;padding:12px;border-radius:6px;margin:12px 0}
    .btn{display:inline-block;background:#0d6efd;color:#fff;padding:10px 16px;border-radius:6px;text-decoration:none}
    .muted{color:#6b7280;font-size:13px}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="header">
      <h2 style="margin:0;font-size:18px">New Appointment Booked</h2>
    </div>

    <div class="content">
      <p>Hello {{ $appointment->vendor?->name ?? 'Vendor' }},</p>

      <p>A new appointment has been created. Details below:</p>

      <div class="meta">
        <strong>Title:</strong> {{ $appointment->title ?? 'Booking' }}<br>
        <strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->start_date)->format('d M Y') }}<br>
        <strong>Time:</strong> {{ $appointment->start_time }} — {{ $appointment->end_time }}<br>
        <strong>Customer:</strong> {{ $appointment->customer?->name ?? 'Customer' }} ({{ $appointment->customer?->email ?? '' }})
      </div>

      <p>
        <a class="btn" href="{{ route('vendor.appointments.index') }}">View Bookings</a>
      </p>

      <p class="muted">If you need to manage this booking, visit your vendor dashboard.</p>
      <p class="muted">Thanks,<br>{{ config('app.name') }}</p>
    </div>
  </div>
</body>
</html>