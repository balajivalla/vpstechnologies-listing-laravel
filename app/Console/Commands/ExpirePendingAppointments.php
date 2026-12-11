<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use mindtwo\Appointable\Enums\AppointmentStatus;

class ExpirePendingAppointments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:expire-pending-appointments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire unpaid appointments older than 15 minutes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = Appointment::where('payment_status', 'pending')
            ->where('created_at', '<', now()->subMinutes(15))
            ->update([
                'status' => AppointmentStatus::Declined->value,
                'payment_status' => 'expired',
            ]);

        $this->info("Expired {$count} pending appointments.");

        return Command::SUCCESS;
    }
}
