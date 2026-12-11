<?php

namespace App\Services;

use Pusher\PushNotifications\PushNotifications;
use Illuminate\Support\Facades\Log;

class PushService
{
    /**
     * Send push to a single user (attempt publishToUsers, fallback to publishToInterests).
     *
     * @param  int         $userId
     * @param  string      $title
     * @param  string      $body
     * @param  string|null $url
     * @return mixed|false
     */
    public static function sendToUser(int $userId, string $title, string $body, ?string $url = null)
    {
        $beams = new PushNotifications([
            'instanceId' => env('PUSHER_BEAMS_INSTANCE_ID'),
            'secretKey'  => env('PUSHER_BEAMS_SECRET_KEY'),
        ]);

        \Log::info('PushService sendToUser', [
            'user' => $userId,
            'title' => $title,
        ]);

        $payload = [
            'web' => [
                'notification' => [
                    'title' => $title,
                    'body'  => $body,
                    'deep_link' => $url,
                    'icon'  => url('/images/notification.png'),
                ],
            ],
        ];

        try {
            // Prefer publishToUsers if available (newer SDKs)
            if (method_exists($beams, 'publishToUsers')) {
                \Log::info('Using publishToUsers for user '.$userId);
                
                $result = $beams->publishToUsers(["user-{$userId}"], $payload);

                \Log::info('publishToUsers result:', ['result' => $result]);

                //dd($result);

                return $result;
                /* return $beams->publishToUsers(
                    ["user-{$userId}"],
                    $payload
                ); */
            }

            // Fallback: publishToInterests (works by targeting interests named like "user-{id}")
            if (method_exists($beams, 'publishToInterests')) {
                \Log::info('Using publishToInterests for user '.$userId);

                return $beams->publishToInterests(
                    ["user-{$userId}"], // interests array
                    $payload
                );
            }

            // No expected method found
            \Log::error('Beams SDK missing publish method', [
                'class' => get_class($beams),
                'methods' => get_class_methods($beams),
            ]);
            return false;
        } catch (\Throwable $ex) {
            \Log::error('BeamsService sendToUser failed: '.$ex->getMessage(), [
                'user' => $userId,
                'title' => $title,
            ]);
            return false;
        }
    }

    /**
     * Publish to an interest (useful for many recipients).
     */
    public static function sendToInterest(string $interest, string $title, string $body, ?string $url = null)
    {
        $beams = new PushNotifications([
            'instanceId' => env('PUSHER_BEAMS_INSTANCE_ID'),
            'secretKey'  => env('PUSHER_BEAMS_SECRET_KEY'),
        ]);

        $payload = [
            'web' => [
                'notification' => [
                    'title' => $title,
                    'body'  => $body,
                    'deep_link' => $url,
                ],
            ],
        ];

        try {
            if (method_exists($beams, 'publishToInterests')) {
                \Log::info('Using publishToInterests for interest '.$interest);

                return $beams->publishToInterests([$interest], $payload);
            }

            if (method_exists($beams, 'publishToUsers')) {
                // If only publishToUsers exists, you must map interest -> users, not ideal.
                \Log::warning('publishToInterests not found, publishToUsers exists but interest->user mapping is required.');
                return false;
            }

            \Log::error('No publish method found on Beams client');
            return false;
        } catch (\Throwable $ex) {
            \Log::error('BeamsService sendToInterest failed: '.$ex->getMessage());
            return false;
        }
    }
}