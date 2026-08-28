<?php

return [

    'base_rate_per_day' => env('PRICING_BASE_RATE_PER_DAY', 3.0),

    'region_surcharges' => [
        'South America' => 0.0,
        'North America' => 0.15,
        'Europe' => 0.20,
        'Asia' => 0.25,
        'Africa' => 0.20,
        'Oceania' => 0.25,
    ],

    'default_surcharge' => 0.20,

];