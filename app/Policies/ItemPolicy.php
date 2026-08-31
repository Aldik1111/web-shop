<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;
use App\Models\Order;
use App\OrderStatus;
use Illuminate\Auth\Access\Response;

class ItemPolicy
{
    public function before(User $user, string $ability): bool|null 
    {
        if ($user->isAdmin()){
            return true;
        }
        return null;
    }
    

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Item $item): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isStore();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Item $item): bool
    {
        return $user->id === $item->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Item $item): bool
    {
        return $user->isStore() && $user->id === $item->user_id
        && !Order::where('item_id', $item->id)
                ->whereIn('status', [OrderStatus::Processing, OrderStatus::Pending])
                ->exists();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Item $item): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Item $item): bool
    {
        return false;
    }
}
