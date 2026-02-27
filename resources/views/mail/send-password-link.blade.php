<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Up Your Password</title>
</head>
<body>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set Up Your Password</title>
</head>
<body style="margin:0; padding:0; background:#f3f4f6; font-family: Arial, Helvetica, sans-serif;">

<!-- Wrapper -->
<div style="max-width:700px; margin:0 auto; padding:20px;">

    <!-- Header -->
    <div style="
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        padding: 35px 20px;
        text-align: center;
        border-radius: 8px 8px 0 0;
    ">
        <h2 style="color:#ffffff; margin:0; font-size:26px;">
            Welcome to ZiPS
        </h2>
        <p style="color:rgba(255,255,255,0.9); margin-top:10px; font-size:15px;">
            Set up your account password to get started
        </p>
    </div>

    <!-- Content -->
    <div style="
        background:#ffffff;
        padding:30px;
        border-radius:0 0 8px 8px;
        box-shadow:0 2px 8px rgba(0,0,0,0.1);
    ">

        <p style="font-size:16px; color:#333;">
            Hello <strong>{{ $user->name }}</strong>,
        </p>

        <p style="font-size:15px; color:#555; line-height:1.6;">
            Thank you for using the <strong>Zanzibar Integrated Planning System (ZiPS)</strong>.
            To complete your account setup, please create a secure password by clicking the button below.
        </p>

        <!-- CTA -->
        <div style="text-align:center; margin:30px 0;">
            <a href="{{ url('/password/reset/'.$token.'?email='.$user->email) }}"
               style="
                    display:inline-block;
                    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
                    color:#ffffff;
                    padding:14px 40px;
                    text-decoration:none;
                    border-radius:6px;
                    font-weight:600;
                    font-size:16px;
               ">
                Set My Password
            </a>
        </div>

        <!-- Info Box -->
        <div style="
            background:#eff6ff;
            border-left:4px solid #0284c7;
            padding:15px;
            border-radius:6px;
            margin-bottom:25px;
        ">
            <p style="margin:0; font-size:14px; color:#0c4a6e;">
                🔐 <strong>Security Note:</strong>  
                This link is for one-time use only and may expire for your protection.
            </p>
        </div>

        <!-- Warning -->
        <div style="
            background:#fef3c7;
            border:1px solid #fcd34d;
            border-left:4px solid #f59e0b;
            padding:15px;
            border-radius:6px;
            margin-bottom:25px;
        ">
            <p style="margin:0; font-size:14px; color:#92400e;">
                <strong>Didn’t request this?</strong><br>
                If you did not request to set up a password, please ignore this email
                or contact <strong>ZPC support</strong> immediately.
            </p>
        </div>

        <!-- Closing -->
        <p style="font-size:14px; color:#555;">
            Best regards,<br>
            <strong>The ZPC Team</strong>
        </p>

    </div>

    <!-- Footer -->
    <div style="text-align:center; padding:20px; font-size:12px; color:#888;">
        <p style="margin:0;">
            © {{ date('Y') }} Zanzibar Planning Commission (ZPC)
        </p>
        <p style="margin-top:6px;">
            This email was sent automatically. Please do not reply.
        </p>
    </div>

</div>

</body>
</html>

</body>
</html>
