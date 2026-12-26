<?php

namespace App\Notifications;

use App\Models\Order;
use App\Support\LaundryCatalog;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        public Order $order,
        public string $fromStatus,
        public string $toStatus
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $meta = LaundryCatalog::statusMeta($this->toStatus);

        return [
            'order_id' => $this->order->id,
            'tracking_code' => $this->order->tracking_code,
            'from_status' => $this->fromStatus,
            'to_status' => $this->toStatus,
            'title' => "Status Laundry {$this->order->tracking_code}: {$this->toStatus}",
            'message' => $meta['description'],
            'url' => route('orders.show', $this->order->id),
        ];
    }
}

