<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Notifications\NewOrderNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderNotificationController extends Controller
{
    /**
     * Mengambil notifikasi pesanan baru milik admin yang sedang login.
     */
    public function index(Request $request): JsonResponse
    {
        $user = auth('admin')->user();

        abort_unless($user, 401);

        $notificationsQuery = $user->notifications()
            ->where('type', NewOrderNotification::class);

        $unreadCount = (clone $notificationsQuery)
            ->whereNull('read_at')
            ->count();

        $notifications = (clone $notificationsQuery)
            ->whereNull('read_at')
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'unread_count' => $unreadCount,
            'notifications' => $notifications,
        ]);
    }

    /**
     * Menandai notifikasi pesanan sebagai sudah dibaca.
     */
    public function markAsRead(
        Request $request,
        string $id
    ): JsonResponse {
        $user = auth('admin')->user();

        abort_unless($user, 401);

        $notification = $user->notifications()
            ->where('type', NewOrderNotification::class)
            ->whereKey($id)
            ->firstOrFail();

        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        $unreadCount = $user->notifications()
            ->where('type', NewOrderNotification::class)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
        ]);
    }
}
