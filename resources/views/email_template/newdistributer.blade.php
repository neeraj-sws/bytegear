<!doctype html>
<html lang="en-US">

<head>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
    <title>ByteGear Team</title>
    <meta name="description" content="Partnership Welcome Email Template">
</head>

<body marginheight="0" topmargin="0" marginwidth="0" style="margin: 0px; background-color: #f2f3f8;" leftmargin="0">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f2f3f8;">
        <tr>
            <td>
                <table role="presentation" cellpadding="0" cellspacing="0" width="600" align="center"
                    style="background-color: #ffffff; border-radius: 8px; padding: 20px; border: 1px solid #e4e4e4;">
                    <tr>
                        <td style="font-size: 24px; font-weight: 600; color: #333333; text-align: center; padding-bottom: 10px;">
                            Welcome to ByteGear
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 16px; color: #555555; text-align: center; padding-bottom: 20px;">
                            Dear {{$data['full_name']}},
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 16px; color: #555555; text-align: center; padding-bottom: 20px;">
                            We are pleased to welcome you as a new partner of ByteGear. We are excited to work together
                            and confident that our products will be a great addition to your offerings.
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 16px; color: #555555; text-align: center; padding-bottom: 20px;">
                            Our team is committed to supporting you every step of the way, and we look forward to a
                            successful and long-term collaboration.
                        </td>
                    </tr>
                    
                    <!-- Image Section -->
                    @if ($data['image'])
                    <tr>
                        <td style="text-align: center; padding-top: 20px;">
                            <img src="{{ asset($data['image']) }}" class="logo" width="145" height="auto" alt="ByteGear Logo" style="max-width: 100%; height: auto; display: block; margin: 0 auto;">
                        </td>
                    </tr>
                    @endif

                    <!-- Signature Section -->
                    <tr>
                        <td style="font-size: 16px; color: #555555; text-align: center; padding-top: 20px;">
                            Best regards,<br>
                            ByteGear Team
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
