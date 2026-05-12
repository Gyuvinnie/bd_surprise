<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Birthday Configuration
    |--------------------------------------------------------------------------
    | Set the birthday date/time for the countdown timer.
    | Format: YYYY-MM-DD HH:MM:SS
    | Timezone uses your APP_TIMEZONE from .env (default: UTC)
    */
    'date' => env('BIRTHDAY_DATE', '2025-12-25 18:00:00'),

    /*
    | Name of the birthday person (used in API responses if needed)
    */
    'name' => env('BIRTHDAY_NAME', 'My Dearest Friend'),

    /*
    | Optional event location info
    */
    'venue' => env('BIRTHDAY_VENUE', 'A Magical Place'),
];