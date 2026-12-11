<?php

namespace App\Traits;

use Illuminate\Support\Facades\Mail;
use Exception;
use Illuminate\Support\Facades\Log;

trait EmailNotificationTrait
{
    /**
     * Send email to a recipient
     *
     * @param string|array $to Email address or array of addresses
     * @param string $subject Email subject
     * @param string $view Blade view path for the email body
     * @param array $data Data to pass to the view
     * @return bool
     */
    public function sendEmailNotification($to, string $subject, string $view, array $data = [])
    {
        try {
            Log::info("Attempting to send email to {$to} using view '{$view}'");

            if (!view()->exists($view)) {
                Log::error("Email view not found: {$view}");
                return false;
            }

            Mail::send($view, $data, function ($message) use ($to, $subject) {
                $message->to($to)
                        ->subject($subject)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            Log::info("✅ Email successfully sent to {$to}");
            return true;

        } catch (Exception $e) {
            Log::error("❌ Email sending error to {$to}: " . $e->getMessage());
            return false;
        }
    }
}