<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestDifferentParams extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test-params {phone} {message?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test SMS with different parameter combinations';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $message = $this->argument('message') ?? 'Test SMS';

        $this->info("Testing different parameter combinations for: {$phone}");

        // Test 1: Original parameters
        $this->testCombination1($phone, $message);
        
        // Test 2: Alternative parameters
        $this->testCombination2($phone, $message);
        
        // Test 3: Minimal parameters
        $this->testCombination3($phone, $message);
    }

    private function testCombination1($phone, $message)
    {
        $this->info("\n=== Test 1: Original Parameters ===");
        $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS';
        $params = [
            'user' => env('SMS_USERNAME'),
            'password' => env('SMS_PASSWORD'),
            'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'number' => $phone,
            'text' => $message,
        ];
        
        $response = Http::asForm()->post($apiUrl, $params);
        
        $this->info("Response: " . $response->body());
    }

    private function testCombination2($phone, $message)
    {
        $this->info("\n=== Test 2: Alternative Parameters ===");
        $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS';
        $params = [
            'username' => env('SMS_USERNAME'),
            'password' => env('SMS_PASSWORD'),
            'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'number' => $phone,
            'message' => $message,
        ];
        
        $response = Http::asForm()->post($apiUrl, $params);
        
        $this->info("Response: " . $response->body());
    }

    private function testCombination3($phone, $message)
    {
        $this->info("\n=== Test 3: Minimal Parameters ===");
        $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS';
        $params = [
            'user' => env('SMS_USERNAME'),
            'pass' => env('SMS_PASSWORD'),
            'sid' => env('SMS_SENDER_ID', 'MSGSMS'),
            'to' => $phone,
            'msg' => $message,
        ];
        
        $response = Http::asForm()->post($apiUrl, $params);
        
        $this->info("Response: " . $response->body());
    }
}
