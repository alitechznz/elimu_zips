<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Change Notification</title>
</head>

<body style="margin:0; padding:0; background:#f3f4f6; font-family: Arial, Helvetica, sans-serif;">

<div style="max-width:700px; margin:0 auto; padding:20px;">

    <!-- Header -->
    <div style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
                padding: 35px 20px;
                text-align: center;
                border-radius: 8px 8px 0 0;">
        <h2 style="color:#ffffff; margin:0; font-size:26px;">
            Password Change Alert
        </h2>
        <p style="color:rgba(255,255,255,0.9); margin-top:10px; font-size:15px;">
            Security notification for your account
        </p>
    </div>

    <!-- Content -->
    <div style="background:#ffffff; padding:30px; border-radius:0 0 8px 8px;
                box-shadow:0 2px 8px rgba(0,0,0,0.1);">

        <p style="font-size:16px; color:#333;">
            Hello <strong>{{ $details['user']->name ?? 'User' }}</strong>,
        </p>

        <p style="font-size:15px; color:#555; line-height:1.6;">
            This email is to inform you that the password for your account
            (<strong>{{ $details['user']->email }}</strong>) was successfully changed.
        </p>

        <!-- Details -->
        <div style="background:#f9fafb;
                    border-left:4px solid #3b82f6;
                    padding:20px;
                    border-radius:6px;
                    margin:25px 0;">

            <h4 style="margin:0 0 15px 0; color:#1e3a8a;">
                Change Details
            </h4>

            <table style="width:100%; font-size:14px;">
                <tr>
                    <td><strong>Date & Time:</strong></td>
                    <td style="text-align:right;">{{ $details['changed_at'] }}</td>
                </tr>
                <tr>
                    <td><strong>IP Address:</strong></td>
                    <td style="text-align:right;">{{ $details['ip'] }}</td>
                </tr>
                <tr>
                    <td><strong>Device / Browser:</strong></td>
                    <td style="text-align:right;">{{ $details['device'] }}</td>
                </tr>
            </table>
        </div>

        <!-- Warning -->
        <div style="background:#fef3c7; border-left:4px solid #f59e0b; padding:15px;">
            <strong>Important:</strong><br>
            If you did NOT perform this action, secure your account immediately.
        </div>

        <!-- CTA -->
        <div style="text-align:center; margin:30px 0;">
            <a href="{{ url('/password/reset/'.$token.'?email='.$details['user']->email) }}"
               style="background:#dc2626; color:#fff; padding:14px 36px;
                      text-decoration:none; border-radius:6px; font-weight:600;">
                Secure My Account
            </a>
        </div>

        <p style="font-size:14px;">
            Regards,<br>
            <strong>{{ config('app.name') }}</strong>
        </p>

    </div>

    <!-- Footer -->
    <div style="text-align:center; padding:20px; font-size:12px; color:#888;">
        © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>

</div>

</body>
</html>
