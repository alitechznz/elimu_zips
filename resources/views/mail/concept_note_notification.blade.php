<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
</head>
<body style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background:#f4f6f8; padding:20px;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" style="background:#ffffff; padding:30px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">

                    <!-- Header -->
                    <tr>
                        <td style="text-align:center; padding-bottom:20px;">
                            <h1 style="color:#003f7f; font-size:24px; margin:0;">{{ $title }}</h1>
                        </td>
                    </tr>

                    <!-- Greeting & Message -->
                    <tr>
                        <td>
                            <p style="font-size:16px; color:#333; margin-bottom:20px;">
                                Hello <strong>{{ $name }}</strong>,
                            </p>

                            <p style="font-size:15px; color:#555; line-height:1.6;">
                                {{ $body }}
                            </p>
                        </td>
                    </tr>

                    <!-- Action Button -->
                    <tr>
                        <td style="text-align:center; padding:30px 0;">
                            <a href="{{ $url }}"
                               style="background:#003f7f; color:#ffffff; padding:14px 24px; text-decoration:none; border-radius:6px; font-weight:bold; font-size:16px; display:inline-block;">
                                View Concept Note
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="border-top:1px solid #e0e0e0; padding-top:20px; text-align:center;">
                            <p style="font-size:13px; color:#777; margin:0;">
                                Sent by: <strong>{{ $sender }}</strong>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
