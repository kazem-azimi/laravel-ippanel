<?php

return [
    'api_key'      => env('IPPANEL_API_KEY'),
    'username'     => env('IPPANEL_USERNAME'),
    'password'     => env('IPPANEL_PASSWORD'),
    'from_number'  => env('IPPANEL_FROM_NUMBER'),

    'otp_pattern'  => env('IPPANEL_OTP_PATTERN'),
    'otp_variable' => env('IPPANEL_OTP_VARIABLE', 'onetimepassword'),

    'urls' => [
        'pattern' => env('IPPANEL_PATTERN_URL', 'https://ippanel.com/api/select'),
        'edge'    => env('IPPANEL_EDGE_URL',    'https://edge.ippanel.com/v1/api/send'),
    ],

    'log_channel' => env('IPPANEL_LOG_CHANNEL'),
    'timeout'     => (int) env('IPPANEL_TIMEOUT', 30),
];
