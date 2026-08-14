<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Item as item;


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
        $this->authorize('create', Cart::class);
        $item = Item::findOrFail($id);
        $user = auth()->user();

        $cartItem = Cart::where('item_id', $item->id)->where('user_id', $user->id)->first();

        if($item->stock>0){
            $item->stock--;
            $item->save();
        } else{
            return redirect()->back()->with('error', "This item to low");
        }
        
        if ($cartItem){
            $cartItem->quantity++;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $user->id,
                'item_id' => $item->id,
                'quantity' => 1,
                'per_price' => $item->price,
            ]);
        }

        
        return redirect()->back();
    }

    public function increase($id){
        $this->authorize('create', Cart::class);
        $cart = Cart::findOrFail($id);
        $item = item::findOrFail($cart->item_id);
        if($item->stock>0){
            $item->stock--;
            $item->save();
        } else{
            return redirect()->back()->with('error', "This item to low");
        }
        $cart->quantity++;
        $cart->save();
        return redirect()->back();
    }

    public function decrease($id){
        $this->authorize('create', Cart::class);
        $cart = cart::findOrFail($id);
        $item = item::findOrFail($cart->item_id);
        if ($cart->quantity > 1){
            $cart->quantity--;
            $cart->save();
        }
        else {
            $cart->delete();
        }
        $item->stock++;
        $item->save();
        return redirect()->back();
    }

}
