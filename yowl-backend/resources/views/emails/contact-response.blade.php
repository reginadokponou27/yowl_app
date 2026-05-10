<!DOCTYPE html>
<html>
<head>
    <title>Response to your message</title>
</head>
<body>
<h2>Hello {{ $contactName }},</h2>

<p>Thank you for contacting us. Here is our response to your message:</p>

<div style="background-color: #f9f9f9; padding: 15px; border-left: 4px solid #007bff; margin: 20px 0;">
    {{ $responseMessage }}
</div>

<p>Best regards,<br>
    The Yowl Team</p>
</body>
</html>
