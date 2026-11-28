<?php

use App\Models\Account;

return [
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => Account::class,
        ],
    ],
];
