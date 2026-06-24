<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Account Verification</title>
    </head>
    <body style="margin:0;padding:0;background:#f5f7fb;font-family:Arial,sans-serif;">
        <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
            <tr>
                <td align="center">
                    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:10px;overflow:hidden;">
                        <tr>
                            <td style="background:#2563eb;padding:20px;text-align:center;color:#ffffff;">
                                <h2 style="margin:0;">Account Verification</h2>
                            </td>
                        </tr>

                        <tr>
                            <td style="padding:30px;">
                                <p>Hello,</p>

                                <p>
                                    To continue with your login or registration process, please use the OTP below:
                                </p>

                                <div style="text-align:center;margin:30px 0;">
                                    <span style="display:inline-block;padding:15px 30px;background:#f3f4f6;border-radius:8px;font-size:30px;font-weight:bold;letter-spacing:6px;color:#111827;">
                                        {{ $otp }}
                                    </span>
                                </div>

                                <p>
                                    This OTP is valid for the next <strong>10 minutes</strong>.
                                </p>

                                <p>
                                    For your security, please do not share this code with anyone.
                                </p>

                                <p>
                                    If you did not request this OTP, you can safely ignore this email.
                                </p>

                                <p>
                                    Regards,<br>
                                    <strong>Your Team</strong>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td style="background:#f9fafb;padding:15px;text-align:center;font-size:12px;color:#6b7280;">
                                © {{ date('Y') }} All Rights Reserved.
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>
