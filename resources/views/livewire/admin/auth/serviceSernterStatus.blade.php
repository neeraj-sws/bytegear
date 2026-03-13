<!DOCTYPE html>
<html>
<head>
    <title>Request Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card mt-5">
            <div class="card-header bg-primary text-white">
            </div>
            <div class="card-body">
                <p>Dear {{ $userName }},</p>
                <p>We are writing to inform you about the status of your recent request:</p>
                
                <h4 class="{{ $status == 2 ? 'text-success' : 'text-danger' }}">
                    Your request has been <strong>{{ $status == 2 ? 'Accepted' : 'Rejected' }}</strong>.
                </h4>
                
                @if ($status == 2)
                    <p>Your login details are as follows:</p>
                    <ul>
                        <li>Email ID: <strong>{{ $serviceCenter->email }}</strong></li>
                        <li>Password: <strong>{{ $serviceCenter->show_password }}</strong></li>
                    </ul>
                @endif
            
                <p>
                    @if($status == 2)
                        We are pleased to let you know that your request has been approved. Thank you for your patience and trust in our process.
                    @else
                        Unfortunately, your request could not be approved at this time. We regret any inconvenience caused and encourage you to contact us for further assistance.
                    @endif
                </p>
                
                <p>Thank you,<br><br>The {{ config('app.name') }} Team</p>
            </div>
            
            <div class="card-footer text-muted text-center">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>
