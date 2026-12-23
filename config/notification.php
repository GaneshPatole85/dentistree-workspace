<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for appointment notifications including email, SMS, and WhatsApp
    |
    */

    'app_url' => env('APP_URL'),

    'appointment_actions' => [
        'confirm_url' => env('APPOINTMENT_CONFIRM_URL'),
        'cancel_url' => env('APPOINTMENT_CANCEL_URL'),
        'complete_url' => env('APPOINTMENT_COMPLETE_URL'),
        'undo_url' => env('APPOINTMENT_UNDO_URL'),
    ],

    'clinic' => [
        'patient_count_base' => max(0, (int) ((env('PATIENT_COUNT_BASE') !== null && env('PATIENT_COUNT_BASE') !== '') ? env('PATIENT_COUNT_BASE') : 0)),
    ],

    'doctor' => [
        'email' => env('DOCTOR_EMAIL', env('MAIL_USERNAME', 'dentistreeimplantcentre@gmail.com')),
        'email_password' => env('MAIL_PASSWORD'),
        'phone' => env('DOCTOR_PHONE', '+91 9869331061'),
        'phone_2' => env('DOCTOR_PHONE_2', '+91 9967967977'),
    ],

    'whatsapp' => [
        'api_url' => 'https://wpbot.in/api/whatsapp-web/send-message',
        'app_key' => env('WHATSAPP_APP_KEY'),
        'auth_key' => env('WHATSAPP_AUTH_KEY'),
    ],

    'fallback' => [
        'use_log_when_mail_not_configured' => true,
        'use_log_when_whatsapp_fails' => true,
    ],
];