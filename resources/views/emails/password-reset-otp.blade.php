<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password reset OTP</title>
</head>
<body style="margin:0;background:#f6f3f1;font-family:Arial,sans-serif;color:#222">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 16px;background:#f6f3f1">
    <tr><td align="center">
        <table role="presentation" width="560" cellspacing="0" cellpadding="0" style="max-width:560px;width:100%;background:#fff;border-radius:12px;overflow:hidden">
            <tr><td style="padding:24px 32px;background:#8f0710;color:#fff"><h1 style="margin:0;font-size:24px">{{ $siteName }}</h1></td></tr>
            <tr><td style="padding:32px">
                <p style="margin-top:0">Hello {{ $userName }},</p>
                <p>Use this 6-digit OTP to reset your password. It expires in 10 minutes.</p>
                <p style="margin:28px 0;padding:18px;text-align:center;background:#f8eeee;font-size:34px;font-weight:bold;letter-spacing:10px;color:#8f0710">{{ $otp }}</p>
                <p style="margin-bottom:0;color:#666">If you did not request a password reset, you can safely ignore this email.</p>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
