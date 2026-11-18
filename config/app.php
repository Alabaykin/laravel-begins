<?php

return [
    'name' => env('APP_NAME', 'Бюро заявок'),
    'version' => '2.0.0',
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost:8000'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Irkutsk'),
    'locale' => env('APP_LOCALE', 'ru'),
    'fallback_locale' => 'en',
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
];
