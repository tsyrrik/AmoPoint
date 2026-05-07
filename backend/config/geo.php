<?php

return [
    'driver'  => env('GEO_DRIVER', 'ipapi'),
    'timeout' => (int) env('GEO_TIMEOUT', 5),
];
