<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SMSService;

class TestSMSOnly extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test-only {phone} {name?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test SMS functionality only (no email)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $name = $this->argument('name') ?? 'Test Patient';

        $this->info("Testing SMS notifications for: {$name} ({$phone})");

        try {
            $smsService = new SMSService();
            
            // Create a mock appointment object for testing
            $mockAppointment = $this->createMockAppointment($phone, $name);

            $this->info("1. Testing SMS to Doctors...");
            $doctorResult = $smsService->sendAppointmentToDoctor($mockAppointment);
            $this->info("   Doctor SMS: " . ($doctorResult ? "✅ Success" : "❌ Failed"));

            $this->info("2. Testing SMS to Patient...");
            $patientResult = $smsService->sendAppointmentRequestToPatient($mockAppointment);
            $this->info("   Patient SMS: " . ($patientResult ? "✅ Success" : "❌ Failed"));

            $this->info('✅ SMS testing completed!');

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
            public $id = 1001;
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
