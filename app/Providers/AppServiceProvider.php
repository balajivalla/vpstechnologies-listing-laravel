<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;

// use App\Actions\CreateAppointment as CustomCreateAppointment;
// use mindtwo\Appointable\Actions\CreateAppointment as BaseCreateAppointment;

use App\Models\ListingMessage;
use App\Models\ListingMessageReply;
// Roopesh Krishna 28-Dec-2025 start
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
// Roopesh Krishna 28-Dec-2025 end

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        \App\Models\Listing::class => \App\Policies\ListingPolicy::class,
        \App\Models\VendorAvailability::class => \App\Policies\VendorAvailabilityPolicy::class,
    ];
    
    
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // override the appointable binding
        // $this->app->bind(BaseCreateAppointment::class, CustomCreateAppointment::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Existing blade component
        Blade::component('layouts.frontend', 'frontend');

        /**
         * ✅ Vendor unread messages counter
         * Shared automatically to ALL vendor views
         */
        /* View::composer('*', function ($view) {

            if (!auth()->check()) {
                $view->with('unreadMessageCount', 0);
                return;
            }

            $vendorId = auth()->id();

            // 1️⃣ Initial unread messages
            $initialUnread = ListingMessage::where('vendor_id', $vendorId)
                ->whereNull('read_at')
                ->count();

            // 2️⃣ Unread replies from users
            $replyUnread = ListingMessageReply::whereNull('read_at')
                ->where('sender_id', '!=', $vendorId)
                ->whereHas('listingMessage', function ($q) use ($vendorId) {
                    $q->where('vendor_id', $vendorId);
                })
                ->count();

            $view->with(
                'unreadMessageCount',
                $initialUnread + $replyUnread
            );
        }); */

        // Roopesh Krishna 28-Dec-2025 start
        View::composer('*', function ($view) {

            if (!Auth::check() || !Auth::user()->hasRole('vendor')) {
                $view->with([
                    'vendorNotifications' => collect(),
                    'vendorNotificationCount' => 0,
                    'unreadMessageCount' => 0,
                ]);
                return;
            }

            $vendorId = Auth::id();

            /**
             * 1️⃣ Admin notifications (approve/reject)
             */
            // $adminNotifications = Notification::where('vendor_id', $vendorId)
            //     ->where('is_read', false)
            //     ->latest()
            //     ->take(10)
            //     ->get()
            //     ->map(function ($n) {
            //         return (object)[
            //             'id' => $n->id,
            //             'type' => $n->type,
            //             'listing' => $n->listing,
            //             'created_at' => $n->created_at,
            //             'is_admin_notification' => true,
            //         ];
            //     });

            // roopesh krishna 30-Dec-2025 start
            $adminNotifications = Notification::where('receiver_id', $vendorId)
            ->where('is_read', false)
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($n) {
                return (object)[
                    'id' => $n->id,
                    'type' => $n->type,
                    'listing' => $n->listing,
                    'created_at' => $n->created_at,
                    'is_admin_notification' => true,
                ];
            });

            // roopesh krishna 30-Dec-2025 end

            $adminCount = $adminNotifications->count();

            /**
             * 2️⃣ Unread messages (initial messages)
             */
            $initialUnread = ListingMessage::where('vendor_id', $vendorId)
                ->whereNull('read_at')
                ->with('user')
                ->get()
                ->map(function ($m) {
                    return (object)[
                        'id' => $m->id,
                        'type' => 'message',
                        'user' => $m->user,
                        'message' => $m->message,
                        'created_at' => $m->created_at,
                        'is_admin_notification' => false,
                    ];
                });

            /**
             * 3️⃣ Unread replies from users
             */
            $replyUnread = ListingMessageReply::whereNull('read_at')
            ->where('sender_id', '!=', $vendorId)
            ->whereHas('listingMessage', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
            })
            ->with('listingMessage.user') // eager load message and user
            ->get()
            ->map(function ($r) {
                $message = $r->listingMessage ?? null; // safe check
                return (object)[
                    'id' => $r->id,
                    'type' => 'reply',
                    'user' => $message?->user, // safe navigation
                    'message' => $message?->message ?? '',
                    'created_at' => $r->created_at,
                    'is_admin_notification' => false,
                ];
            });

            /**
             * 4️⃣ Combine admin notifications + messages + replies
             */
            $vendorNotifications = $adminNotifications
                ->concat($initialUnread)
                ->concat($replyUnread)
                ->sortByDesc('created_at')
                ->take(10);

            $messageUnreadCount = $initialUnread->count() + $replyUnread->count();
            $vendorNotificationCount = $adminCount + $messageUnreadCount;

            $view->with([
                'vendorNotifications' => $vendorNotifications,
                'vendorNotificationCount' => $vendorNotificationCount,
                'unreadMessageCount' => $messageUnreadCount, // for side nav
            ]);
        });
        // Roopesh Krishna 28-Dec-2025 end
        
        /**
         * ✅ User unread messages counter
         * Shared automatically to ALL user views
         */
        // View::composer('*', function ($view) {

        //     if (!auth()->check()) {
        //         $view->with('userUnreadMessageCount', 0);
        //         return;
        //     }

        //     $userId = auth()->id();

        //     $userUnreadMessageCount = ListingMessageReply::whereNull('read_at')
        //         ->whereHas('listingMessage', function ($q) use ($userId) {
        //             $q->where('user_id', $userId)
        //             ->whereColumn(
        //                 'listing_message_replies.sender_id',
        //                 'listing_messages.vendor_id'
        //             );
        //         })
        //         ->count();

        //     $view->with('userUnreadMessageCount', $userUnreadMessageCount);
        // });

        // Roopesh Krishna 31-Dec-2025 start
        View::composer('*', function ($view) {

            if (!auth()->check()) {
                $view->with([
                    'userUnreadMessageCount' => 0,
                    'userUnreadMessages' => collect(),
                ]);
                return;
            }

            $userId = auth()->id();

            // 🔢 TOTAL UNREAD COUNT
            $unreadCount = ListingMessageReply::whereNull('read_at')
                ->whereHas('listingMessage', function ($q) use ($userId) {
                    $q->where('user_id', $userId)
                    ->whereColumn(
                        'listing_message_replies.sender_id',
                        'listing_messages.vendor_id'
                    );
                })
                ->count();

            // 📩 RECENT UNREAD MESSAGES (for dropdown)
            $recentUnread = ListingMessageReply::with([
                    'listingMessage.listing',
                    'listingMessage.vendor'
                ])
                ->whereNull('read_at')
                ->whereHas('listingMessage', function ($q) use ($userId) {
                    $q->where('user_id', $userId)
                    ->whereColumn(
                        'listing_message_replies.sender_id',
                        'listing_messages.vendor_id'
                    );
                })
                ->latest()
                ->limit(5)
                ->get();

            $view->with([
                'userUnreadMessageCount' => $unreadCount,
                'userUnreadMessages' => $recentUnread,
            ]);
        });
        // Roopesh Krishna 31-Dec-2025 end


        // Roopesh Krishna 28-Dec-2025 start
        // // After including dropdown to show list
        // View::composer('components.admin-layout', function ($view) {
        //     if (Auth::check() && Auth::user()->hasRole('super-admin')) {
        //         $notifications = Notification::where('vendor_id', Auth::id())
        //                             ->where('is_read', false)
        //                             ->latest()
        //                             ->take(10)
        //                             ->get();

        //         $notificationCount = $notifications->count();

        //         $view->with([
        //             'notifications' => $notifications,
        //             'notificationCount' => $notificationCount,
        //         ]);
        //     } else {
        //         // For non-admins, pass empty values to avoid undefined variable
        //         $view->with([
        //             'notifications' => collect(),
        //             'notificationCount' => 0,
        //         ]);
        //     }
        // });

        // Roopesh Krishna 30-Dec-2025 start
        View::composer('*', function ($view) {
            if (!Auth::check()) return;

            $notifications = Notification::where('receiver_id', Auth::id())
                ->where('is_read', false)
                ->latest()
                ->take(10)
                ->get();

            $view->with([
                'notifications' => $notifications,
                'notificationCount' => $notifications->count(),
            ]);
        });
        // Roopesh Krishna 30-Dec-2025 end

        // To send Approve / Reject notification to vendor

        // View::composer('components.vendor-layout', function ($view) {
        //     $vendorNotifications = Notification::where('vendor_id', auth()->id())
        //                                     ->where('is_read', false)
        //                                     ->latest()
        //                                     ->take(10)
        //                                     ->get();

        //     $vendorNotificationCount = $vendorNotifications->count();

        //     $view->with([
        //         'vendorNotifications' => $vendorNotifications,
        //         'vendorNotificationCount' => $vendorNotificationCount,
        //     ]);
        // });
        // Roopesh Krishna 28-Dec-2025 end

        // Roopesh Krishna 30-Dec-2025 start
        View::composer('components.vendor-layout', function ($view) {
            $vendorNotifications = Notification::where('receiver_id', auth()->id())
                                            ->where('is_read', false)
                                            ->latest()
                                            ->take(10)
                                            ->get();

            $vendorNotificationCount = $vendorNotifications->count();

            $view->with([
                'vendorNotifications' => $vendorNotifications,
                'vendorNotificationCount' => $vendorNotificationCount,
            ]);
        });

        // Roopesh Krishna 30-Dec-2025 end

    }
}