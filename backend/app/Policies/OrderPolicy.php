<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isPartner()) {
            $active = $order->activeAssignment();

            return $active !== null && $active->partner_id === $user->id;
        }

        return $user->isCustomer() && $order->customer_id === $user->id;
    }

    public function checkout(User $user, Order $order): bool
    {
        if (! $user->isCustomer() || $order->customer_id !== $user->id) {
            return false;
        }

        return in_array($order->status, [OrderStatus::Draft, OrderStatus::AwaitingPayment], true);
    }
}
