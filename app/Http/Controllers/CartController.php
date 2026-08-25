<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Item;
use Illuminate\Support\Facades\DB;


class CartController extends Controller
{
    
    public function index(){
        $cart = Cart::where('user_id', auth()->id())->with('item')->get();

        $sum = $cart->sum(function ($cart){
            return $cart->item->price * $cart->quantity;
        });
        return view('cart.index', compact('cart', 'sum'));
    }


    public function add($id){
        $result = DB::transaction(function () use ($id){
            $item = Item::whereKey($id)->lockForUpdate()->FirstOrFail();
            $this->authorize('create', [Cart::class, $item]);
            $user = auth()->user();

            $cartItem = Cart::where('item_id', $item->id)->where('user_id', $user->id)->lockForUpdate()->first();

            if($item->stock<=0){return false; }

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
            return true;
        });

        if(!$result){
            return redirect()->back()->with('error', "Item out of stock");
        }
        
        return redirect()->back()->with('success', "Cart created");
    }

    public function increase($id){
        $result = DB::transaction(function () use ($id){
            $cart = Cart::whereKey($id)->lockForUpdate()->firstOrFail();
            $this->authorize('update', $cart);
            $item = Item::whereKey($cart->item_id)->lockForUpdate()->firstOrFail();
            if($item->stock<=0){ return false; }

            $item->stock--;
            $item->save();

            $cart->quantity++;
            $cart->save();
            return true;
        });

        if(!$result) {
            return redirect()->back()->with('error', "This item to low");
        }
        return redirect()->back();
    }

    public function decrease($id){
        DB::transaction(function () use ($id){
            $cart = Cart::whereKey($id)->lockForUpdate()->firstOrFail();
            $this->authorize('update', $cart);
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
        return redirect()->back()->with('success');
    }

}
