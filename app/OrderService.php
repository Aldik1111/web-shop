<?php

namespace App;

use App\Models\Cart;
use App\Models\Item;

use App\Models\Order;
use App\Models\User;
use App\OrderServiceInterface;
use Illuminate\Support\Facades\DB;
use Override;

class OrderService implements OrderServiceInterface
{
    
    #[Override]
    public function createSingle(User $user, Item $item, int $quantity): Order
    {
        return DB::transaction(function () use ($user, $item, $quantity) {
            $item = Item::whereKey($item -> id)->lockForUpdate()->firstOrFail();

            if ($item->stock < $quantity) { 
                 throw new \RuntimeException('out of stock'); 
                }
            $order = Order::where('item_id', $item->id)
                ->where('user_id', $user->id)
                ->where('status', OrderStatus::Pending)
                ->first();

            $item->decrement('stock', $quantity);
            if ($order){
                $order->quantity += $quantity;
                $order->total_price = $order->quantity * $order->per_price;
                $order->save();
            } else {
                $order = Order::createFrom($user, $item, $quantity);
            }
            return $order;
        });
    }

    public function convertCartLine(User $user, Cart $cart): void
    {
        $item = Item::whereKey($cart->item_id)->lockForUpdate()->firstOrFail();
        if ($cart->user_id !== $user->id){
            throw new \RuntimeException('cart does not delong to user');
        }

        $order = Order::where('item_id', $item->id)
            ->where('user_id', $user->id)
            ->where('status', OrderStatus::Pending)
            ->lockForUpdate()    
            ->first();

        if ($order){
            $order->quantity+= $cart->quantity;
            $order->total_price =  $order->quantity * $order->per_price;
            $order->save();
        } else {
            $order = Order::createFrom($user, $item, $cart->quantity);
        }
        $cart->delete();
    }

    #[Override]
    public function createFromCartItem(User $user, Cart $cart): void
    {
        DB::transaction(function () use ($user, $cart){
            $this->convertCartLine($user, $cart);
        });   
    }

    #[Override]
    public function createFromCart(User $user): void
    {
        DB::transaction(function () use ($user){
            $carts = Cart::where('user_id', $user->id)->lockForUpdate()->get();

            foreach ($carts as $cart){
                $this->convertCartLine($user, $cart);
            }
        });
    }
    

    #[Override]
    public function cancel(Order $order): void{
        DB::transaction(function () use ($order){
                $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                $item = Item::whereKey($order->item_id)->lockForUpdate()->firstOrFail();
                if ($order->isCancelable()){

                    $item->increment('stock', $order->quantity);
                    $item->save();

                    $order->status = OrderStatus::Cancelled;
                    $order->save();
                } else {
                    throw new \RuntimeException('You cant cancel this order');
                }
        });
    }
}