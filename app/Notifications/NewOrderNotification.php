<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Order $order
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'new_order',
            'title' => 'Pesanan baru masuk',
            'message' => 'Pesanan ' . $this->order->order_number
                . ' dari ' . ($this->order->user?->name ?? 'Pelanggan')
                . ' menunggu diproses.',
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'customer_name' => $this->order->user?->name ?? 'Pelanggan',
            'grand_total' => (float) $this->order->getGrandTotal(),
            'status' => $this->order->status,
            'url' => route('admin.orders.show', $this->order->id),
        ];
    }
}
