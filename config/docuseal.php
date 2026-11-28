<?php

return [
    'api_key' => env('DOCUSEAL_API_KEY'),
    'user_email' => env('DOCUSEAL_USER_EMAIL'),
    'host' => env('DOCUSEAL_HOST', 'docuseal.com'),
    'webhook_secret' => env('DOCUSEAL_WEBHOOK_SECRET'),
    'webhook_hmac_secret' => env('DOCUSEAL_WEBHOOK_HMAC_SECRET'),
];
