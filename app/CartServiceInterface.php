<?php
namespace App;

use App\Models\Cart;
use App\Models\User;
use App\Models\Item;

interface CartServiceInterface {
    public function add(User $user, Item $item): void;
    public function increase(Cart $cart): void;
    public function decrease(Cart $cart): void;
}