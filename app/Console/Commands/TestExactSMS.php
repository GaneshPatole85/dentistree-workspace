<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestExactSMS extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test-exact {phone} {message?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test SMS with exact .env configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $message = $this->argument('message') ?? 'Test SMS from Dental System';

        $this->info("Testing SMS with exact .env config to: {$phone}");
        $this->info("Message: {$message}");

        try {
            // Use exact URL from .env
            $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS?';
            
            // Try with original parameter names from your first message
            $params = [
                'user' => env('SMS_USERNAME'),
                'password' => env('SMS_PASSWORD'),
                'senderid' => env('SMS_SENDER_ID', 'MSGSMS'),
                'channel' => 'Promo',
                'DCS' => '0',
                'flashsms' => '0',
                'number' => $phone,
                'text' => $message,
                'route' => 'Default1',
            ];

            $this->info("API URL: {$apiUrl}");
            $this->info("Parameters: " . json_encode($params));

            // Try GET request with query parameters
            $queryString = http_build_query($params);
            $fullUrl = $apiUrl . $queryString;
            
            $this->info("Full URL: {$fullUrl}");
            
            $response = Http::get($fullUrl);

            $this->info("Status: " . $response->status());
            $this->info("Response: " . $response->body());

            if ($response->successful()) {
                $responseData = json_decode($response->body(), true);
                if (isset($responseData['ErrorCode']) && $responseData['ErrorCode'] == '0') {
                    $this->info('✅ SMS sent successfully!');
                } else {
                    $this->error('❌ SMS API returned error: ' . ($responseData['ErrorMessage'] ?? 'Unknown error'));
                }
            } else {
                $this->error('❌ HTTP Error: ' . $response->status());
            }

        } catch (\Exception $e) {
            $this->error('❌ Exception: ' . $e->getMessage());
        }
    }
}
