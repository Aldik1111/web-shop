<?php

namespace App;

use App\Models\Cart;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;

use App\OrderServiceInterface;


use App\Exceptions\OutOfStockException;
use App\Exceptions\CartDoesNotBelongToUserException;
use App\Exceptions\ItLacksBalanceException;
use App\Exceptions\OrderNotCancelableException;
use App\Models\Transactions;
use Illuminate\Support\Facades\DB;
use Override;

class OrderService implements OrderServiceInterface
{
    
    #[Override]
    public function createSingle(User $user, Item $item, int $quantity): Order
    {
        return DB::transaction(function () use ($user, $item, $quantity) {
            $item = Item::whereKey($item -> id)->lockForUpdate()->firstOrFail();
            $user = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $store = User::whereKey($item->user_id)->lockForUpdate()->firstOrFail();
            if ($item->stock < $quantity) { 
                 throw new OutOfStockException(); 
                }
            else if ($user->money < $item->price * $quantity) {
                throw new ItLacksBalanceException();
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
            Transactions::create([
                'sender_id' => $user->id,
                'recepient_id' => $store->id,
                'order_id' => $order->id,
                'type' => TransactionType::Payment,
                'amount' => $item->price * $quantity,
            ]); 
            $user->money -= $item->price;
            $store->money += $item->price;
            $user->save();
            $store->save();

            return $order;
        });
    }

    public function convertCartLine(User $user, Cart $cart): void
    {
        $item = Item::whereKey($cart->item_id)->lockForUpdate()->firstOrFail();
        $user = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
        $store = User::whereKey($item->user_id)->lockForUpdate()->firstOrFail();
        
        if ($cart->user_id !== $user->id){
            throw new CartDoesNotBelongToUserException();
        }
        else if ($user->money < $item->price * $cart->quantity) {
            throw new ItLacksBalanceException();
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
        Transactions::create([
            'sender_id' => $user->id,
            'recepient_id' => $store->id,
            'order_id' => $order->id,
            'type' => TransactionType::Payment,
            'amount' => $item->price,
        ]); 
        $user->money -= $item->price;
        $user->save();
        $store->money += $item->price;
        $store->save();
        $cart->delete();
    }

    #[Override]
    public function createFromCartItem(User $user, Cart $cart): void
    {
        DB::transaction(function () use ($user, $cart){
            $user = Item::whereKey($user->id)->lockForUpdate()->firstOrFail();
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
            $user = User::whereKey($order->user_id)->lockForUpdate()->firstOrFail();
            $store = User::whereKey($item->user_id)->lockForUpdate()->firstOrFail();

            if ($order->isCancelable()){

                $item->increment('stock', $order->quantity);
                $item->save();

                $order->status = OrderStatus::Cancelled;
                $order->save();
            } else {
                throw new OrderNotCancelableException();
            }

            Transactions::create([
                'sender_id' => $store->id,
                'recepient_id' => $user->id,
                'order_id' => $order->id,
                'type' => TransactionType::Refund,
                'amount' => $item->price,
            ]); 
            $user->money += $item->price * $order->quantity;
            $user->save();
            $store->money -=$item->price * $order->quantity;
            $store->save();
        });
    }
}