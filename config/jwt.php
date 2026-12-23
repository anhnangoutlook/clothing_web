<?php

return [
    'secret' => env('JWT_SECRET') ?: env('APP_KEY'),
    'lifetime_seconds' => (int) env('JWT_LIFETIME_SECONDS', 900),
    'refresh_lifetime_days' => (int) env('JWT_REFRESH_LIFETIME_DAYS', 30),
];
