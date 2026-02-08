<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ env('APP_NAME') }} – New Contact Message</title>
</head>
<body style="margin:0; padding:0; background-color:#f5f7fa; font-family: Arial, Helvetica, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:6px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

                    <!-- Header -->
                    <tr>
                        <td style="padding:20px 30px; border-bottom:1px solid #eaeaea; text-align:center;">
                            <img
                                src="{{ asset('images/logo.jpeg') }}"
                                alt="{{ env('APP_NAME') }} Logo"
                                style="max-height:60px; margin-bottom:10px;"
                            >
                            <h2 style="margin:10px 0 0; color:#333;">
                                {{ env('APP_NAME') }}
                            </h2>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px;">
                            <p style="margin-top:0; color:#555;">
                                Hello Admin,
                            </p>

                            <p style="color:#555;">
                                You have received a new contact message via <strong>{{ env('APP_NAME') }}</strong>.
                                Please find the details below:
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0;">
                                <tr>
                                    <td style="padding:8px 0; color:#333; width:100px;">
                                        <strong>Name:</strong>
                                    </td>
                                    <td style="padding:8px 0; color:#555;">
                                        {{ $data['name'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#333;">
                                        <strong>Email:</strong>
                                    </td>
                                    <td style="padding:8px 0; color:#555;">
                                        {{ $data['email'] }}
                                    </td>
                                </tr>
                            </table>

                            <p style="margin-bottom:5px; color:#333;">
                                <strong>Message:</strong>
                            </p>

                            <div style="padding:15px; background:#f8f9fb; border:1px solid #eaeaea; border-radius:4px; color:#555; line-height:1.6;">
                                {{ $data['message'] }}
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:15px 30px; border-top:1px solid #eaeaea; text-align:center; color:#999; font-size:12px;">
                            © {{ date('Y') }} {{ env('APP_NAME') }}.
                            This email was generated from the website contact form.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
