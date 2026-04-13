<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Inquiry</title>
</head>
<body style="margin:0;padding:24px;background:#f4f7fb;font-family:Arial,Helvetica,sans-serif;color:#142033;">
    <div style="max-width:680px;margin:0 auto;background:#ffffff;border:1px solid #e4eaf5;border-radius:24px;padding:28px;">
        <p style="margin:0 0 10px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#405ff2;">AutoSphere Contact Form</p>
        <h1 style="margin:0 0 18px;font-size:28px;">New inquiry received</h1>

        <div style="display:grid;gap:12px;">
            <div><strong>Name:</strong> {{ $payload['name'] }}</div>
            <div><strong>Email:</strong> {{ $payload['email'] }}</div>
            <div><strong>Phone:</strong> {{ $payload['phone'] ?: 'Not provided' }}</div>
            <div><strong>Subject:</strong> {{ $payload['subject'] }}</div>
        </div>

        <div style="margin-top:20px;padding:18px;border-radius:18px;background:#f6f8ff;border:1px solid #e4eaf5;">
            <strong style="display:block;margin-bottom:8px;">Message</strong>
            <div style="color:#5f718a;line-height:1.75;white-space:pre-wrap;">{{ $payload['message'] }}</div>
        </div>
    </div>
</body>
</html>
