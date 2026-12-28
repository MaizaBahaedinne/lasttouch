<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'analytics' => env('GOOGLE_ANALYTICS_ID'), // G-...
        'tag_manager' => env('GOOGLE_TAG_MANAGER_ID'), // GTM-..., facultatif
        'verification' => env('GOOGLE_SITE_VERIFICATION'),
    ],
    'bing' => ['verification' => env('BING_SITE_VERIFICATION')],
    // Codes publics, visibles dans la page : un par compte Meta.
    'facebook' => ['verification' => ['helxjkmf174etxtkzxkwsrcm2e1leq', 'clh0xe28vgnr10w72x8l14hop6rz70']],

    // Agenda de la boite mail (cPanel). Vide : aucun echange avec l'agenda.
    'caldav' => [
        'url' => env('CALDAV_URL'),
        'username' => env('CALDAV_USERNAME', env('MAIL_USERNAME')),
        'password' => env('CALDAV_PASSWORD', env('MAIL_PASSWORD')),
    ],

];
