<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestPasswordEncoding extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test-password {phone} {message?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test SMS with different password encoding';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $message = $this->argument('message') ?? 'Test SMS';

        $this->info("Testing password encoding for: {$phone}");

        // Test 1: Raw password
        $this->testRawPassword($phone, $message);
        
        // Test 2: URL encoded password
        $this->testEncodedPassword($phone, $message);
        
        // Test 3: Different password format
        $this->testDifferentPassword($phone, $message);
    }

    private function testRawPassword($phone, $message)
    {
        $this->info("\n=== Test 1: Raw Password ===");
        $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS';
        $params = [
            'user' => env('SMS_USERNAME'),
            'password' => env('SMS_PASSWORD'),
            'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'number' => $phone,
            'text' => $message,
        ];
        
        $response = Http::asForm()->post($apiUrl, $params);
        $this->info("Password: [MASKED]");
        $this->info("Response: " . $response->body());
    }

    private function testEncodedPassword($phone, $message)
    {
        $this->info("\n=== Test 2: URL Encoded Password ===");
        $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS';
        $params = [
            'user' => env('SMS_USERNAME'),
            'password' => urlencode((string) env('SMS_PASSWORD')),
            'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'number' => $phone,
            'text' => $message,
        ];
        
        $response = Http::asForm()->post($apiUrl, $params);
        $this->info("Password: [MASKED URL-ENCODED]");
        $this->info("Response: " . $response->body());
    }

    private function testDifferentPassword($phone, $message)
    {
        $this->info("\n=== Test 3: Different Password Format ===");
        $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS';
        $params = [
            'user' => env('SMS_USERNAME'),
            'password' => rawurlencode((string) env('SMS_PASSWORD')),
            'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'number' => $phone,
            'text' => $message,
        ];
        
        $response = Http::asForm()->post($apiUrl, $params);
        $this->info("Password: [MASKED RAWURL-ENCODED]");
        $this->info("Response: " . $response->body());
    }
}
