<?php
namespace App;

use App\Models\Cart;
use App\Models\Item;
use App\Models\User;

use App\CartServiceInterface;
use App\Exceptions\OutOfStockException;
use Illuminate\Support\Facades\DB;
use Override;

class CartService implements CartServiceInterface
{
    #[Override]
    public function add(User $user, Item $item): void
    {
        DB::transaction(function () use ($user, $item){
            $item = Item::whereKey($item->id)->lockForUpdate()->firstOrFail();
            $cartItem = Cart::where('item_id', $item->id)->where('user_id', $user->id)->lockForUpdate()->first();

            if($item->stock<=0){
                throw new OutOfStockException();
            }

            $item->stock--;
            $item->save();
            
            if ($cartItem){
                $cartItem->quantity++;
                $cartItem->save();
            } else {
                Cart::create([
                    'user_id' => $user->id,
                    'item_id' => $item->id,
                    'quantity' => 1,
                ]);
            }
        });
    }

    #[Override]
    public function increase(Cart $cart): void
    {
        DB::transaction(function () use ($cart){
            $cart = Cart::whereKey($cart->id)->lockForUpdate()->firstOrFail();
            $item = Item::whereKey($cart->item_id)->lockForUpdate()->firstOrFail();
            if($item->stock<=0){ 
                throw new OutOfStockException();
            }

            $item->stock--;
            $item->save();

            $cart->quantity++;
            $cart->save();
        });
    }

    #[Override]
    public function decrease(Cart $cart): void
    {
        DB::transaction(function () use ($cart){
            $cart = Cart::whereKey($cart->id)->lockForUpdate()->firstOrFail();
            $item = Item::whereKey($cart->item_id)->lockForUpdate()->firstOrFail();
            if ($cart->quantity > 1){
                $cart->quantity--;
                $cart->save();
            }
            else {
                $cart->delete();
            }
            $item->stock++;
            $item->save();
        });
    }
}

