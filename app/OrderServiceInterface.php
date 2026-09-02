<?php

namespace App;

use App\Models\Cart;
use App\Models\User;
use App\Models\Item;
use App\Models\Order;

interface OrderServiceInterface
{
    public function createFromCartItem(User $user, Cart $cart): void;
    public function createFromCart(User $user): void;
    public function createSingle(User $user, Item $item, int $quantity): Order;
    public function cancel(Order $order): void;
}
