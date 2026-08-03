<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $mailData['subject'] ?? 'Notification' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- yahan dynamic body content aayega -->
        {!! $mailData['body'] ?? '' !!}
    </div>
</body>
</html>