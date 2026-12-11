<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Mail\AppointmentBookedMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendAppointmentBookedEmails implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $appointmentId) {}

    public function handle()
    {
        $appointment = Appointment::with(['vendor','customer'])->find($this->appointmentId);

        if (!$appointment) return;

        // Vendor
        Mail::to($appointment->vendor->email)
            ->send(new AppointmentBookedMail($appointment));

        // Customer
        Mail::to($appointment->customer->email)
            ->send(new AppointmentBookedMail($appointment));

        // Admins (throttled)
        User::role('admin')->chunk(5, function ($admins) use ($appointment) {
            foreach ($admins as $admin) {
                Mail::to($admin->email)
                    ->send(new AppointmentBookedMail($appointment));
                sleep(1); // prevent rate-limit
            }
        });

        User::role('super-admin')->chunk(5, function ($super_admins) use ($appointment) {
            foreach ($super_admins as $admin) {
                Mail::to($admin->email)
                    ->send(new AppointmentBookedMail($appointment));
                sleep(1); // prevent rate-limit
            }
        });
    }
}