<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Administrator
    |--------------------------------------------------------------------------
    |
    | The only address that can sign in to the admin. It is read from the
    | server's environment and never from the browser. Nobody can sign in
    | while it is empty.
    |
    */

    'email' => env('ADMIN_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Login codes
    |--------------------------------------------------------------------------
    |
    | The hourly, daily and wrong-guess limits count every visitor together,
    | so switching IP addresses doesn't help an attacker. If one of them ever
    | locks you out, run "php artisan admin:unlock" on the server.
    |
    */

    'otp_ttl_minutes' => 5,

    'otp_max_attempts' => 5,

    'otp_resend_seconds' => 60,

    'otp_max_codes_per_hour' => 10,

    'otp_max_codes_per_day' => 30,

    'otp_max_wrong_guesses_per_day' => 20,

];
