<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f6f9fc;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .header {
            text-align: center;
            padding-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            color: #333333;
        }

        .content {
            color: #555;
            line-height: 1.6;
        }

        .password-box {
            background-color: #f0f4f8;
            padding: 15px;
            font-size: 18px;
            text-align: center;
            font-weight: bold;
            color: #333;
            border-radius: 6px;
            margin: 20px 0;
        }

        .footer {
            margin-top: 30px;
            font-size: 13px;
            color: #999;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Password Reset Notification</h2>
        </div>
        <div class="content">
            <p>Dear {{ $name }},</p>

            <p>We have received a request to reset your account password. A new password has been generated for your
                account.</p>

            <p>Please use the password below to log in:</p>

            <div class="password-box">
                {{ $newpassword }}
            </div>

            <p>It is recommended that you change your password after logging in for better security.</p>

            <p>Regards,<br>Support Team</p>
        </div>

        <div class="footer">
            © {{ date('Y') }} All rights reserved.
        </div>
    </div>
</body>

</html>
