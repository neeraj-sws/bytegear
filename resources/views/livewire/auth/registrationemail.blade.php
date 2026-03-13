<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Profile Complete</title>
</head>
<body>
    <p>Hello {{ ucwords($name) }},</p>

    <h3>Service Details:</h3>
    <ul style="margin-top: 15px; margin-bottom: 15px;">
        <li>{{ ucwords($name) }}</li>
        {{-- <li><strong>Service Category:</strong> {{ $category }}</li> --}}
        <li>{{ $date }}</li>
    </ul>
    
    <p>We are thrilled to welcome you to our community. We believe that your expertise and dedication will greatly contribute to our growth.</p>

    <p>As you embark on this journey with us, we want to ensure you have all the necessary documents and information to start smoothly. To get started, please click on the link below to submit your documents for further processing:</p>

    <p style=" margin: 30px 0px;"><a class="btn btn-sm" href="{{ route('ragistrationform', base64_encode($id)) }}" style="color: white;text-decoration: none;padding: 10px;border: 1px solid #0869bd;border-radius: 6px;background: #0869bd;}">Complete Your Profile</a></p>

    
    


</body>
</html>