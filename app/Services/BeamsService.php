<?php
namespace App\Services;

use Pusher\PushNotifications\PushNotifications;
use Illuminate\Support\Facades\Log;

class BeamsService
{
    protected static function client(): PushNotifications
    {
        return new PushNotifications([
            'instanceId' => env('PUSHER_BEAMS_INSTANCE_ID'),
            'secretKey'  => env('PUSHER_BEAMS_SECRET_KEY'),
        ]);
    }

    /**
     * Send a push to a single user. Tries publishToUsers() else falls back to publishToInterests().
     */
    public static function sendToUser(int $userId, string $title, string $body, ?string $url = null)
    {
        $beams = self::client();

        $payload = [
            'web' => [
                'notification' => [
                    'title' => $title,
                    'body'  => $body,
                    'deep_link' => $url,
                    //'icon'  => url('/images/notification.png'),
                ],
            ],
        ];

        try {
            if (method_exists($beams, 'publishToUsers')) {
                Log::info("BeamsService: using publishToUsers for user {$userId}");
                $result = $beams->publishToUsers(["user-{$userId}"], $payload);

                \Log::info('publishToUsers result:', ['result' => $result]);

                //dd($result);
                return $result;
                //return $beams->publishToUsers(["user-{$userId}"], $payload);
            }

            if (method_exists($beams, 'publishToInterests')) {
                Log::info("BeamsService: falling back to publishToInterests for user {$userId}");
                return $beams->publishToInterests(["user-{$userId}"], $payload);
            }

            Log::error('BeamsService: no publish method available', ['methods' => get_class_methods($beams)]);
            return false;
        } catch (\Throwable $ex) {
            Log::error('BeamsService sendToUser error: '.$ex->getMessage(), ['user' => $userId]);
            return false;
        }
    }

    /**
     * Send to an interest (useful for admin groups)
     */
    public static function sendToInterest(string $interest, string $title, string $body, ?string $url = null)
    {
        $beams = self::client();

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
            if (method_exists($beams, 'publishToInterests')) {
                return $beams->publishToInterests([$interest], $payload);
            }

            Log::warning('BeamsService.sendToInterest: publishToInterests not available');
            return false;
        } catch (\Throwable $ex) {
            Log::error('BeamsService sendToInterest error: '.$ex->getMessage());
            return false;
        }
    }

    /**
     * Generate an auth token for the current user (used by JS setUserId tokenProvider).
     * Returns the raw token string.
     */
    public static function generateTokenForUserId(string $userIdentifier)
    {
        $beams = self::client();
        //$tken = $beams->generateToken($userIdentifier);
        //dd($tken);
        return $beams->generateToken($userIdentifier);
    }
}