<?php

return [

    'cleaning_url' => env('CLEANING_API_URL', 'https://leonardo-alexander-data-cleaning.hf.space/process'),

    'clean2_fee' => (int) env('DATACORE_CLEAN2_FEE', 25000),

    'entry_reward' => (int) env('DATACORE_ENTRY_REWARD', 2000),

    'min_topup' => (int) env('DATACORE_MIN_TOPUP', 10000),

    'max_topup' => (int) env('DATACORE_MAX_TOPUP', 10000000),

];
