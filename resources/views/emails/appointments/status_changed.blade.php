<!doctype html><html><head><meta charset="utf-8"><title>Appointment Status Updated</title>
<style>body{font-family:Arial,Helvetica,sans-serif;color:#333;background:#f6f8fa;margin:0}.wrap{max-width:700px;margin:24px auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 6px 18px rgba(0,0,0,.06)}.header{background:#343a40;color:#fff;padding:18px 24px}.content{padding:24px}.meta{background:#f1f5f9;padding:12px;border-radius:6px;margin:12px 0}.muted{color:#6b7280;font-size:13px}</style></head>
<body>
  <div class="wrap">
    <div class="header"><h2 style="margin:0;font-size:18px">Appointment Status Updated</h2></div>
    <div class="content">
      <p>Hello {{ $recipientName }},</p>
      <p>The appointment "{{ $appointment->title ?? 'Booking' }}" has been <strong>{{ ucfirst($newStatus) }}</strong>.</p>
      <div class="meta">
        <strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->start_date)->format('d M Y') }}<br>
        <strong>Time:</strong> {{ $appointment->start_time }} — {{ $appointment->end_time }}<br>
      </div>
      <p class="muted">Thanks,<br>{{ config('app.name') }}</p>
    </div>
  </div>
</body></html>