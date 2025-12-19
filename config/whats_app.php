<?php

return [
    'token' => env('WHATSAPP_TOKEN', ''),
    'url' => env('WHATSAPP_URL', ''),
    'instance' => env('WHATSAPP_INSTANCE', ''),

    // Performance & Reliability
    'timeout' => env('WHATSAPP_TIMEOUT', 30),
    'retry_times' => env('WHATSAPP_RETRY_TIMES', 3),
    'retry_sleep' => env('WHATSAPP_RETRY_SLEEP', 100), // milliseconds

    // Caching
    'cache_flow_ttl' => env('WHATSAPP_CACHE_FLOW_TTL', 3600), // 1 hour
];


