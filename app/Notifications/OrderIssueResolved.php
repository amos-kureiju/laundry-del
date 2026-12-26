<?php

namespace App\Notifications;

use App\Models\OrderIssue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderIssueResolved extends Notification
{
    use Queueable;

    public function __construct(public OrderIssue $issue) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $order = $this->issue->order;

        return [
            'issue_id' => $this->issue->id,
            'order_id' => $order->id,
            'tracking_code' => $order->tracking_code,
            'title' => "Update Laporan {$order->tracking_code}: {$this->issue->status}",
            'message' => $this->issue->admin_resolution ?: 'Laporan kendala Anda telah ditindaklanjuti oleh petugas.',
            'url' => route('orders.show', $order->id),
        ];
    }
}
