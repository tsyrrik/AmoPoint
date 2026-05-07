<?php

return [
    // Только endpoint трекера должен принимать cross-origin запросы.
    // /api/weather-reports: внутренний роут, /admin/*: под auth.
    'paths' => ['api/track'],

    'allowed_methods' => ['POST', 'OPTIONS'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Content-Type', 'Accept'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
