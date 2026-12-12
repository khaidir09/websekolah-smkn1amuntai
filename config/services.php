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

    // Portal Nuxt: Laravel memanggil POST purge_url (header X-Purge-Token) saat konten publik berubah.
    // Kosong = purge dimatikan; halaman tetap diperbarui oleh SWR 60 detik.
    'frontend' => [
        'purge_url' => env('FRONTEND_PURGE_URL'),
        'purge_token' => env('FRONTEND_PURGE_TOKEN'),
    ],

    // Statistik beranda (JSON publik dari SIM sekolah). Kosong = pakai data lokal (isian manual / akun guru & TAS).
    'sim' => [
        'student_stats_url' => env('SIM_STUDENT_STATS_URL', 'https://sim.smkn1amuntai.sch.id/api/index.php?action=statistik_murid_publik'),
        'employee_stats_url' => env('SIM_EMPLOYEE_STATS_URL', 'https://sim.smkn1amuntai.sch.id/api/index.php?action=statistik_gtk_publik'),
        'employee_list_url' => env('SIM_EMPLOYEE_LIST_URL', 'https://sim.smkn1amuntai.sch.id/api/index.php?action=daftar_gtk_publik'),
    ],

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret' => env('TURNSTILE_SECRET_KEY'),
    ],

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

];
