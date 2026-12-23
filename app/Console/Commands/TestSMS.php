<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SMSService;

class TestSMS extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test {phone} {message?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test SMS functionality by sending a test message';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $message = $this->argument('message') ?? 'Test SMS from Dental Appointment System';

        $this->info("Sending test SMS to: {$phone}");
        $this->info("Message: {$message}");

        try {
            $smsService = new SMSService();
            
            // Create a mock appointment object for testing
            $mockAppointment = $this->createMockAppointment($phone);

            $success = $smsService->sendAppointmentToDoctor($mockAppointment);

            if ($success) {
                $this->info('✅ SMS sent successfully!');
            } else {
                $this->error('❌ SMS failed to send. Check logs for details.');
            }

        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
        }
    }

    /**
     * Create a mock appointment object for testing
     */
    private function createMockAppointment($phone = null)
    {
        return new class($phone) {
            public $first_name = 'Test';
            public $last_name = 'Patient';
            public $preferred_date;
            public $preferred_time_slot = '10:00 AM';
            public $phone;

            public function __construct($phone)
            {
                $this->preferred_date = date('Y-m-d');
                $this->phone = $phone;
            }
        };
    }
}
