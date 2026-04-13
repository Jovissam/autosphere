<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to AutoSphere</title>
</head>
<body style="margin:0;padding:0;background:#f4f7fb;font-family:Arial,Helvetica,sans-serif;color:#142033;">
    <div style="max-width:640px;margin:0 auto;padding:32px 20px;">
        <div style="background:linear-gradient(135deg,#405ff2,#6d86ff);border-radius:28px;padding:36px 32px;color:#ffffff;">
            <p style="margin:0 0 12px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;opacity:.84;">Welcome to AutoSphere</p>
            <h1 style="margin:0;font-size:34px;line-height:1.05;">Your next car just got easier to find.</h1>
            <p style="margin:18px 0 0;font-size:16px;line-height:1.7;color:rgba(255,255,255,.88);">
                Hi {{ $user->name }}, you’re officially in. Your AutoSphere account is ready for saving cars, asking questions, and tracking vehicles worth coming back to.
            </p>
        </div>

        <div style="background:#ffffff;border:1px solid #e4eaf5;border-radius:24px;padding:28px 28px 18px;margin-top:20px;">
            <h2 style="margin:0 0 14px;font-size:22px;color:#142033;">What you can do now</h2>
            <div style="margin-bottom:16px;padding:16px 18px;border-radius:18px;background:#f6f8ff;border:1px solid #e4eaf5;">
                <strong style="display:block;margin-bottom:6px;">Save the cars you love</strong>
                <span style="color:#5f718a;line-height:1.7;">Build your shortlist and revisit promising listings without starting over.</span>
            </div>
            <div style="margin-bottom:16px;padding:16px 18px;border-radius:18px;background:#f6f8ff;border:1px solid #e4eaf5;">
                <strong style="display:block;margin-bottom:6px;">Ask real questions on listings</strong>
                <span style="color:#5f718a;line-height:1.7;">Comment directly on any car and get clarity on delivery, features, and availability.</span>
            </div>
            <div style="margin-bottom:16px;padding:16px 18px;border-radius:18px;background:#f6f8ff;border:1px solid #e4eaf5;">
                <strong style="display:block;margin-bottom:6px;">Move faster with delivery and payment support</strong>
                <span style="color:#5f718a;line-height:1.7;">Talk to the AutoSphere team about low shipping and flexible installment plans for qualified buyers.</span>
            </div>

            <a href="{{ route('home') }}" style="display:inline-block;margin-top:8px;padding:14px 22px;border-radius:999px;background:#405ff2;color:#ffffff;text-decoration:none;font-weight:700;">
                Explore inventory
            </a>
        </div>

        <p style="margin:18px 4px 0;color:#6b7c95;font-size:14px;line-height:1.7;">
            Need help right away? Reply to this email or contact the team at {{ config('contact.sales_email') }}.
        </p>
    </div>
</body>
</html>
