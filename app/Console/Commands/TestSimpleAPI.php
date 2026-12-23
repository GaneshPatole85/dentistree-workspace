<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestSimpleAPI extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test-simple-api {phone} {message?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test with minimal API parameters';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $message = $this->argument('message') ?? 'Test';

        $this->info("Testing minimal API for: {$phone}");

        // Try the most basic parameters
        $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS';
        $params = [
            'user' => env('SMS_USERNAME'),
            'password' => env('SMS_PASSWORD'),
            'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'number' => $phone,
            'text' => $message,
        ];

        $this->info("Minimal Params: " . json_encode($params));
        
        $response = Http::asForm()->post($apiUrl, $params);
        
        $this->info("Response: " . $response->body());
        $this->info("Status: " . $response->status());
    }
}
