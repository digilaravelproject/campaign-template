<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {{ $themeMeta['name'] }}</title>
</head>
<body style="margin:0;padding:0;background-color:{{ $palette['bg'] }};font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:{{ $palette['bg'] }};padding:40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#ffffff;border-radius:18px;overflow:hidden;border:1px solid {{ $palette['card_border'] }};box-shadow:0 18px 40px rgba(0,0,0,0.06);">
                    <!-- Header Banner -->
                    <tr>
                        <td style="background:{{ $palette['header_bg'] }};padding:42px 36px;text-align:center;color:#ffffff;">
                            <div style="display:inline-block;padding:6px 14px;border-radius:999px;background:rgba(255,255,255,0.16);font-size:11px;letter-spacing:1.4px;text-transform:uppercase;font-weight:700;margin-bottom:14px;">
                                {{ $palette['tagline'] }}
                            </div>
                            <h1 style="margin:0;font-size:28px;line-height:1.2;font-weight:700;letter-spacing:0.5px;">
                                {{ $themeMeta['name'] }}
                            </h1>
                            <p style="margin:10px 0 0;font-size:14px;color:rgba(255,255,255,0.85);">
                                Welcome to your new account
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding:36px 36px 28px;">
                            <h2 style="margin:0 0 12px;font-size:20px;color:#111827;">
                                Hello {{ $user->name }},
                            </h2>
                            <p style="margin:0 0 18px;font-size:15px;line-height:1.65;color:#4b5563;">
                                Thank you for creating an account with <strong>{{ $themeMeta['name'] }}</strong>. Your profile is ready—you can now explore our curated collections, track your orders, and manage your personal details anytime.
                            </p>

                            <!-- Account Summary Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:{{ $palette['bg'] }};border:1px solid {{ $palette['card_border'] }};border-radius:12px;margin:22px 0;">
                                <tr>
                                    <td style="padding:18px 20px;">
                                        <p style="margin:0 0 10px;font-size:12px;text-transform:uppercase;letter-spacing:0.8px;color:#6b7280;font-weight:700;">
                                            Account Summary
                                        </p>
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:14px;color:#1f2937;">
                                            <tr>
                                                <td style="padding:4px 0;color:#6b7280;width:110px;">Name</td>
                                                <td style="padding:4px 0;font-weight:600;">{{ $user->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:4px 0;color:#6b7280;">Email</td>
                                                <td style="padding:4px 0;font-weight:600;">{{ $user->email }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:4px 0;color:#6b7280;">Store Theme</td>
                                                <td style="padding:4px 0;font-weight:600;">{{ $themeMeta['name'] }} ({{ $themeMeta['slug'] }})</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:26px 0 10px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/'.$themeMeta['slug'].'/account') }}"
                                           style="display:inline-block;background-color:{{ $palette['accent'] }};color:#ffffff;text-decoration:none;padding:13px 28px;border-radius:10px;font-size:14px;font-weight:700;letter-spacing:0.3px;">
                                            Visit My Account
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:20px 36px;background-color:{{ $palette['accent_soft'] }};text-align:center;font-size:12px;color:#4b5563;">
                            <p style="margin:0;">
                                You received this email because you registered at <strong>{{ $themeMeta['name'] }}</strong>.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
