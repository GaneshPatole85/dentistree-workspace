<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SMS Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the SMS settings for your application.
    | The DesignHost SMS API is used for sending SMS notifications.
    |
    */

    'default' => 'designhost',

    'providers' => [
        'designhost' => [
            'api_url' => env('SMS_URL', 'http://sms.designhost.in/api/mt/SendSMS?'),
            'username' => env('SMS_USERNAME'),
            'password' => env('SMS_PASSWORD'),
            'api_key' => env('SMS_API_KEY'),
            'sender_id' => env('SMS_SENDER_ID', 'MSGSMS'),
            'route' => env('SMS_ROUTE', 'Default1'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SMS Templates
    |--------------------------------------------------------------------------
    |
    | Predefined message templates for different types of notifications.
    |
    */

    'templates' => [
        'appointment_doctor' => 'New Appointment: {patient_name} booked on {date} at {time}',
        'appointment_confirmation' => 'Dear {patient_name}, your appointment is confirmed on {date} at {time}. Thank you!',
        'appointment_cancelled' => 'Dear {patient_name}, your appointment on {date} at {time} has been cancelled. Please contact us for rescheduling.',
    ],

    /*
    |--------------------------------------------------------------------------
    | SMS Settings
    |--------------------------------------------------------------------------
    |
    | General settings for SMS functionality.
    |
    */

    'enabled' => env('SMS_ENABLED', true),
    'log_messages' => env('SMS_LOG_MESSAGES', true),
    'max_retries' => env('SMS_MAX_RETRIES', 3),
];
