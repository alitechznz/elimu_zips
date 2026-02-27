<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset Request</title>
    <style>
        body {
            margin:0;
            padding:0;
            background:#f3f4f6;
            font-family: Arial, Helvetica, sans-serif;
            color:#333;
        }
        a { text-decoration:none; }
        @media only screen and (max-width: 600px) {
            .wrapper { padding: 15px !important; }
            .btn { width: 100% !important; padding: 14px 0 !important; }
        }
    </style>
</head>
<body>

<div class="wrapper" style="max-width:700px; margin:0 auto; padding:20px;">

    <!-- Header -->
    <div style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
                padding:35px 20px; text-align:center;
                border-radius:8px 8px 0 0;">
        <h2 style="color:#fff; margin:0;">Password Reset Request</h2>
        <p style="color:rgba(255,255,255,.9); margin-top:10px;">
            Secure your account with a new password
        </p>
    </div>

    <!-- Content -->
    <div style="background:#fff; padding:30px; border-radius:0 0 8px 8px;">

        <p>Hello <strong>{{ $user->name ?? 'User' }}</strong>,</p>

        <p>
            We received a request to reset the password for your account
            (<strong>{{ $user->email }}</strong>).
        </p>

        <!-- Temporary Password -->
        <div style="background:#f9fafb; border-left:4px solid #3b82f6;
                    padding:20px; margin:25px 0; text-align:center;">
            <h4>Your Temporary Password</h4>
            <p style="font-size:20px; font-weight:bold;">
                {{ $temporaryPassword }}
            </p>
            <small>
                Expires at: {{ $expiresAt->format('d M Y \\a\\t H:i') }}
            </small>
        </div>

        <!-- CTA -->
        <div style="text-align:center; margin:30px 0;">
            <a href="{{ url('/password/reset/'.$token.'?email='.$user->email) }}"
               class="btn"
               style="background:#2563eb; color:#fff;
                      padding:14px 36px; border-radius:6px;
                      font-weight:600;">
                Reset My Password
            </a>
        </div>

        <p>
            Regards,<br>
            <strong>{{ config('app.name') }}</strong>
        </p>
    </div>

    <div style="text-align:center; padding:20px; font-size:12px; color:#888;">
        © {{ date('Y') }} {{ config('app.name') }}
    </div>

</div>
</body>
</html>
