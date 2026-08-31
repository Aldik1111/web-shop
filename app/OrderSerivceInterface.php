<?php

namespace App;

use App\Models\Cart;
use App\Models\User;
use App\Models\Item;
use App\Models\Order;

interface OrderSerivceInterface
{
    public function createFormCartItem(User $user, Cart $cart): void;
    public function createFormCart(User $user): void;
    public function createSingle(User $user, Item $item, int $quantity): Order;
    public function cancel(Order $order): void;
}
