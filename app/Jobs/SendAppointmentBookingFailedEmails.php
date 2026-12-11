<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Mail\AppointmentBookingFailedMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendAppointmentBookingFailedEmails implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $appointmentId,
        public string $paymentType, // first_payment | final_payment
        public float $amount
    ) {}

    public function handle(): void
    {
        $paymentLabel = $this->paymentType === 'final_payment'
            ? 'final payment'
            : 'first payment';

        $amountFormatted = number_format($this->amount, 2);

        $appointment = Appointment::with(['vendor','customer'])
            ->find($this->appointmentId);

        if (!$appointment) {
            return;
        }

        /* -------------------------
         | Vendor
         ------------------------- */
        if ($appointment->vendor?->email) {
            Mail::to($appointment->vendor->email)
                ->send(new AppointmentBookingFailedMail(
                    $appointment,
                    "User {$appointment->customer?->name} tried {$paymentLabel} of ₹{$amountFormatted}, but payment failed."
                ));
        }

        /* -------------------------
         | Customer
         ------------------------- */
        if ($appointment->customer?->email) {
            Mail::to($appointment->customer->email)
                ->send(new AppointmentBookingFailedMail(
                    $appointment,
                    "Your {$paymentLabel} of ₹{$amountFormatted} could not be completed."
                ));
        }

        /* -------------------------
         | Admins (throttled)
         ------------------------- */
        User::role('admin')->chunk(5, function ($admins) use ($appointment, $paymentLabel, $amountFormatted) {
            foreach ($admins as $admin) {
                Mail::to($admin->email)
                    ->send(new AppointmentBookingFailedMail(
                        $appointment,
                        "Payment failed: {$paymentLabel} of ₹{$amountFormatted} by {$appointment->customer?->name}."
                    ));

                sleep(1);
            }
        });

        User::role('super-admin')->chunk(5, function ($admins) use ($appointment, $paymentLabel, $amountFormatted) {
            foreach ($admins as $admin) {
                Mail::to($admin->email)
                    ->send(new AppointmentBookingFailedMail(
                        $appointment,
                        "Payment failed: {$paymentLabel} of ₹{$amountFormatted} by {$appointment->customer?->name}."
                    ));

                sleep(1);
            }
        });
    }
}