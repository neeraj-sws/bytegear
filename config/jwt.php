<?php
return [
    'secret_key' => env('JWT_SECRET_KEY', 'eyJhbGciOiJIUzI1NiJ9'),
    'issuer_claim' => env('JWT_ISSUER', 'WEBAPP'),
    'audience_claim' => env('JWT_AUDIENCE', 'THE_AUDIENCE'),
];