<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Brief;
use App\Models\User;

class BriefPolicy
{
    public function view(User $user, Brief $brief): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isCustomer() && $brief->customer_id === $user->id;
    }

    public function update(User $user, Brief $brief): bool
    {
        if (! $user->isCustomer() || $brief->customer_id !== $user->id) {
            return false;
        }

        $order = $brief->order;

        return $order === null || $order->status === OrderStatus::Draft;
    }

    public function submit(User $user, Brief $brief): bool
    {
        return $this->update($user, $brief);
    }
}
