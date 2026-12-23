<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestAPIEndpoint extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test-endpoint {phone} {message?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test different API endpoints';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $message = $this->argument('message') ?? 'Test SMS';

        $this->info("Testing different API endpoints for: {$phone}");

        // Test 1: Original endpoint
        $this->testEndpoint1($phone, $message);
        
        // Test 2: Without /api/mt/
        $this->testEndpoint2($phone, $message);
        
        // Test 3: Different domain
        $this->testEndpoint3($phone, $message);
    }

    private function testEndpoint1($phone, $message)
    {
        $this->info("\n=== Test 1: Original Endpoint ===");
        $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS';
        $params = [
            'user' => env('SMS_USERNAME'),
            'password' => env('SMS_PASSWORD'),
            'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'number' => $phone,
            'text' => $message,
        ];
        
        $response = Http::asForm()->post($apiUrl, $params);
        $this->info("URL: {$apiUrl}");
        $this->info("Response: " . $response->body());
    }

    private function testEndpoint2($phone, $message)
    {
        $this->info("\n=== Test 2: Direct SendSMS ===");
        $apiUrl = 'http://sms.designhost.in/SendSMS';
        $params = [
            'user' => env('SMS_USERNAME'),
            'password' => env('SMS_PASSWORD'),
            'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'number' => $phone,
            'text' => $message,
        ];
        
        $response = Http::asForm()->post($apiUrl, $params);
        $this->info("URL: {$apiUrl}");
        $this->info("Response: " . $response->body());
    }

    private function testEndpoint3($phone, $message)
    {
        $this->info("\n=== Test 3: HTTPS Endpoint ===");
        $apiUrl = 'https://sms.designhost.in/api/mt/SendSMS';
        $params = [
            'user' => env('SMS_USERNAME'),
            'password' => env('SMS_PASSWORD'),
            'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'number' => $phone,
            'text' => $message,
        ];
        
        $response = Http::asForm()->post($apiUrl, $params);
        $this->info("URL: {$apiUrl}");
        $this->info("Response: " . $response->body());
    }
}
