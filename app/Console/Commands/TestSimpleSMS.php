<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestSimpleSMS extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test-simple {phone} {message?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test simple SMS without service layer';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $message = $this->argument('message') ?? 'Test SMS from Dental System';

        $this->info("Testing simple SMS to: {$phone}");
        $this->info("Message: {$message}");

        try {
            // Direct API call
            $apiUrl = 'http://sms.designhost.in/api/mt/SendSMS';
            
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

            $response = Http::asForm()->post($apiUrl, $params);

            $this->info("Status: " . $response->status());
            $this->info("Response: " . $response->body());

            if ($response->successful()) {
                $this->info('✅ SMS sent successfully!');
            } else {
                $this->error('❌ SMS failed: ' . $response->status());
            }

        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
        }
    }
}
