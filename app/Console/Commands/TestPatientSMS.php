<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SMSService;

class TestPatientSMS extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test-patient {phone} {name?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test patient SMS functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $name = $this->argument('name') ?? 'Test Patient';

        $this->info("Testing patient SMS to: {$phone}");
        $this->info("Patient name: {$name}");

        try {
            $smsService = new SMSService();
            
            // Create a mock appointment object for testing
            $mockAppointment = $this->createMockAppointment($phone, $name);

            $success = $smsService->sendAppointmentRequestToPatient($mockAppointment);

            if ($success) {
                $this->info('✅ Patient SMS sent successfully!');
            } else {
                $this->error('❌ Patient SMS failed to send. Check logs for details.');
            }

        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
        }
    }

    /**
     * Create a mock appointment object for testing
     */
    private function createMockAppointment($phone, $name)
    {
        return new class($phone, $name) {
            public $id = 999;
            public $first_name;
            public $last_name = 'Test';
            public $preferred_date;
            public $preferred_time_slot = '10:00 AM';
            public $phone;

            public function __construct($phone, $name)
            {
                $this->first_name = $name;
                $this->preferred_date = date('Y-m-d');
                $this->phone = $phone;
            }
        };
    }
}
