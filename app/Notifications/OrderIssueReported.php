<?php

namespace App\Notifications;

use App\Models\OrderIssue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderIssueReported extends Notification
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
        $typeLabel = $this->issue->typeMeta()['short'];

        return [
            'issue_id' => $this->issue->id,
            'order_id' => $order->id,
            'tracking_code' => $order->tracking_code,
            'title' => "Laporan {$typeLabel} • {$order->tracking_code}",
            'message' => "{$order->customer_name} ({$order->dormitory}): {$this->issue->description}",
            'url' => route('admin.dashboard', ['tab' => 'issues']),
        ];
    }
}
