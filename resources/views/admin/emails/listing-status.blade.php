<!DOCTYPE html>
<html>
<head>
    <title>{{ $subject }}</title>
</head>
<body style="font-family: Arial, sans-serif; color:#333;">
    <p>Hello <strong>{{ $name }}</strong>,</p>
    <p>{!! $messageText !!}</p>
    <p>Thank you,<br>{{ config('app.name') }}</p>
</body>
</html>