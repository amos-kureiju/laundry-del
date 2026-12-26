<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Order $order): bool
    {
        return $order->canBeEditedBy($user);
    }

    public function delete(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $order->user_id === $user->id
            && $order->normalizedStatus() === 'Dijemput'
            && $order->created_at?->isToday();
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    public function confirm(User $user, Order $order): bool
    {
        return $order->canBeConfirmedBy($user);
    }

    public function reportIssue(User $user, Order $order): bool
    {
        return $order->user_id === $user->id;
    }
}
