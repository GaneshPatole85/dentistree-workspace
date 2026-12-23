<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DoctorNotificationService;
use App\Services\EmailService;

class TestFullFlow extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:test-full-flow {phone} {name?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test complete appointment notification flow';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $phone = $this->argument('phone');
        $name = $this->argument('name') ?? 'Test Patient';

        $this->info("Testing full notification flow for: {$name} ({$phone})");

        try {
            $emailService = new EmailService();
            $notificationService = new DoctorNotificationService($emailService);
            
            // Create a mock appointment object for testing
            $mockAppointment = $this->createMockAppointment($phone, $name);

            $this->info("Sending appointment notifications...");
            $notificationService->sendAppointmentNotification($mockAppointment);

            $this->info('✅ Full notification flow completed!');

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
            public $id = 1000;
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
